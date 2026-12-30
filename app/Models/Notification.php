<?php

namespace App\Models;

use App\Events\NotificationCreated;
use App\Jobs\RecordNotificationJob;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'action_url',
        'icon',
        'color',
        'read',
        'data',
    ];

    protected $appends = [
        'is_read',
        'read_at',
    ];

    protected static ?string $cachedLocalMac = null;

    protected static bool $localMacResolved = false;

    protected function casts(): array
    {
        return [
            'read' => 'array',
            'data' => 'array',
        ];
    }

    /**
     * The associated user (actor or recipient).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Resolve the currently authenticated user across default and admin guards.
     */
    public static function resolveViewer(?User $user = null): ?User
    {
        if ($user instanceof User) {
            return $user;
        }

        $authUser = Auth::user() ?? Auth::guard('admin')->user();

        return $authUser instanceof User ? $authUser : null;
    }

    /**
     * Determine the JSON bucket name for a user's read receipt.
     */
    public static function roleBucket(?User $user): string
    {
        if (! $user) {
            return 'user';
        }

        $role = strtolower((string) ($user->role ?? 'user'));

        return match ($role) {
            'superadmin' => 'superadmin',
            'admin' => 'admin',
            default => 'user',
        };
    }

    /**
     * Detect the reader's MAC address on localhost or the local LAN when available.
     * Returns null when the client sits behind a remote router and Layer-2 info isn't exposed.
     */
    public static function detectMacAddress(?string $ip = null): ?string
    {
        if ($ip === null && ! app()->runningInConsole()) {
            try {
                $ip = request()->ip();
            } catch (\Throwable $e) {
                $ip = null;
            }
        }

        $isLoopback = empty($ip)
            || in_array($ip, ['127.0.0.1', '::1', 'localhost'], true)
            || (! app()->runningInConsole() && $ip === ($_SERVER['SERVER_ADDR'] ?? null));

        if ($isLoopback) {
            return self::detectLocalAdapterMac();
        }

        if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return null;
        }

        try {
            $safeIp = escapeshellarg($ip);
            $output = @shell_exec("arp -a {$safeIp} 2>&1");
            if (is_string($output) && preg_match('/([0-9a-f]{2}[:-]){5}[0-9a-f]{2}/i', $output, $matches)) {
                return strtoupper(str_replace('-', ':', $matches[0]));
            }
        } catch (\Throwable $e) {
            // Leave null if ARP lookup is restricted by host policy.
        }

        return null;
    }

    /**
     * Read the local host adapter MAC address once per process.
     */
    protected static function detectLocalAdapterMac(): ?string
    {
        if (self::$localMacResolved) {
            return self::$cachedLocalMac;
        }

        self::$localMacResolved = true;

        try {
            if (PHP_OS_FAMILY === 'Windows') {
                $output = @shell_exec('getmac /FO CSV /NH 2>&1');
                if (is_string($output) && preg_match('/([0-9a-f]{2}-){5}[0-9a-f]{2}/i', $output, $matches)) {
                    self::$cachedLocalMac = strtoupper(str_replace('-', ':', $matches[0]));

                    return self::$cachedLocalMac;
                }
            } else {
                foreach (glob('/sys/class/net/*/address') ?: [] as $file) {
                    if (str_contains($file, '/lo/')) {
                        continue;
                    }
                    $mac = trim((string) @file_get_contents($file));
                    if ($mac !== '' && $mac !== '00:00:00:00:00:00') {
                        self::$cachedLocalMac = strtoupper($mac);

                        return self::$cachedLocalMac;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Leave null if shell/sysfs access is disabled.
        }

        return null;
    }

    /**
     * Scope notifications visible to the given user or current viewer.
     * Superadmins and Admins see untargeted notifications plus notifications targeted to them.
     * Regular users see their own notifications plus any broadcast notification (`data->audience = 'all'`).
     */
    public function scopeForUser($query, ?User $user = null)
    {
        $viewer = self::resolveViewer($user);

        if (! $viewer) {
            return $query->whereRaw('1 = 0');
        }

        if ($viewer->isAdmin()) {
            return $query->where(function ($q) use ($viewer) {
                $q->whereNull('data')
                    ->orWhereNull('data->target_user_id')
                    ->orWhere('data->target_user_id', (int) $viewer->id);
            });
        }

        return $query->where(function ($q) use ($viewer) {
            $q->where('user_id', $viewer->id)
                ->orWhere('data->audience', 'all');
        });
    }

    /**
     * Scope notifications not yet read by the given user (or current viewer).
     */
    public function scopeUnread($query, ?User $user = null)
    {
        $viewer = self::resolveViewer($user);
        if (! $viewer) {
            return $query->whereRaw('1 = 0');
        }

        $bucket = self::roleBucket($viewer);
        $userKey = (string) $viewer->id;

        return $query->where(function ($q) use ($bucket, $userKey) {
            $q->whereNull('read')
                ->orWhereNull("read->{$bucket}->{$userKey}");
        });
    }

    /**
     * Scope notifications already read by the given user (or current viewer).
     */
    public function scopeRead($query, ?User $user = null)
    {
        $viewer = self::resolveViewer($user);
        if (! $viewer) {
            return $query->whereRaw('1 = 0');
        }

        $bucket = self::roleBucket($viewer);
        $userKey = (string) $viewer->id;

        return $query->whereNotNull('read')
            ->whereNotNull("read->{$bucket}->{$userKey}");
    }

    /**
     * Return this user's read receipt entry from the JSON `read` column, or null if unread.
     */
    public function readEntryFor(?User $user = null): ?array
    {
        $viewer = self::resolveViewer($user);
        if (! $viewer) {
            return null;
        }

        $reads = is_array($this->read) ? $this->read : [];
        $bucket = self::roleBucket($viewer);
        $userKey = (string) $viewer->id;

        $entry = $reads[$bucket][$userKey] ?? null;

        return is_array($entry) ? $entry : null;
    }

    /**
     * Check whether the given user (or current viewer) has read this notification.
     */
    public function isReadBy(?User $user = null): bool
    {
        return $this->readEntryFor($user) !== null;
    }

    /**
     * Return the Carbon timestamp when the given user read this notification.
     */
    public function readAtFor(?User $user = null): ?Carbon
    {
        $entry = $this->readEntryFor($user);
        if (! $entry || empty($entry['read_at'])) {
            return null;
        }

        try {
            return Carbon::parse($entry['read_at']);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Return separated read receipts grouped by role bucket (`superadmin`, `admin`, `user`).
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function readReceiptsByRole(): array
    {
        $reads = is_array($this->read) ? $this->read : [];

        return [
            'superadmin' => array_values(array_filter(is_array($reads['superadmin'] ?? null) ? $reads['superadmin'] : [], 'is_array')),
            'admin' => array_values(array_filter(is_array($reads['admin'] ?? null) ? $reads['admin'] : [], 'is_array')),
            'user' => array_values(array_filter(is_array($reads['user'] ?? null) ? $reads['user'] : [], 'is_array')),
        ];
    }

    /**
     * Virtual `is_read` attribute evaluated for the current viewer.
     */
    public function getIsReadAttribute(): bool
    {
        return $this->isReadBy();
    }

    /**
     * Virtual `read_at` attribute evaluated for the current viewer.
     */
    public function getReadAtAttribute(): ?string
    {
        return $this->readAtFor()?->toIso8601String();
    }

    /**
     * Queue a notification record so HTTP requests finish quickly.
     */
    public static function record(array $attributes): ?self
    {
        try {
            RecordNotificationJob::dispatch($attributes);

            return null;
        } catch (\Throwable $e) {
            Log::warning('Queue dispatch failed, falling back to sync notification: ' . $e->getMessage());

            return self::recordSync($attributes);
        }
    }

    /**
     * Persist a notification immediately.
     */
    public static function recordSync(array $attributes): self
    {
        $notification = self::create([
            'user_id' => $attributes['user_id'] ?? null,
            'type' => $attributes['type'] ?? 'general',
            'title' => $attributes['title'] ?? 'Notification',
            'message' => $attributes['message'] ?? '',
            'action_url' => $attributes['action_url'] ?? null,
            'icon' => $attributes['icon'] ?? 'bell',
            'color' => $attributes['color'] ?? 'indigo',
            'read' => null,
            'data' => $attributes['data'] ?? null,
        ]);

        try {
            event(new NotificationCreated($notification));
        } catch (\Throwable $e) {
            Log::info('Broadcast notification skipped: ' . $e->getMessage());
        }

        return $notification;
    }

    /**
     * Mark this notification as read for the specified user (or current viewer),
     * saving their user_id, role, timestamp, and detected MAC address into the JSON `read` column.
     */
    public function markAsRead(?User $user = null, ?string $macAddress = null): bool
    {
        $viewer = self::resolveViewer($user);
        if (! $viewer) {
            return false;
        }

        $reads = is_array($this->read) ? $this->read : [];
        $bucket = self::roleBucket($viewer);
        $userKey = (string) $viewer->id;

        if (! isset($reads[$bucket]) || ! is_array($reads[$bucket])) {
            $reads[$bucket] = [];
        }

        $reads[$bucket][$userKey] = [
            'user_id' => (int) $viewer->id,
            'name' => (string) $viewer->name,
            'role' => $bucket,
            'read_at' => now()->toIso8601String(),
            'mac_address' => $macAddress ?? self::detectMacAddress(),
        ];

        $this->read = $reads;

        return $this->save();
    }

    /**
     * Remove only the specified user's (or current viewer's) read receipt from the JSON `read` column.
     */
    public function markAsUnread(?User $user = null): bool
    {
        $viewer = self::resolveViewer($user);
        if (! $viewer) {
            return false;
        }

        $reads = is_array($this->read) ? $this->read : [];
        $bucket = self::roleBucket($viewer);
        $userKey = (string) $viewer->id;

        if (isset($reads[$bucket][$userKey])) {
            unset($reads[$bucket][$userKey]);
            if (empty($reads[$bucket])) {
                unset($reads[$bucket]);
            }
        }

        $this->read = empty($reads) ? null : $reads;

        return $this->save();
    }
}
