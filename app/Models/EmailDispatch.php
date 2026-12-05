<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmailDispatch extends Model
{
    use HasFactory;

    public const STATUS_SEND = 'send';
    public const STATUS_UNSEND = 'unsend';
    public const STATUS_FAILED = 'failed';

    public const TYPE_SUBSCRIBER = 'subscriber';
    public const TYPE_USER = 'user';
    public const TYPE_ADMIN = 'admin';

    protected $fillable = [
        'email_id',
        'recipient_type',
        'recipient_ref_id',
        'recipient_name',
        'recipient_email',
        'audience_group',
        'subject',
        'body_html',
        'status',
        'attempts',
        'error_message',
        'sent_by',
        'last_attempted_at',
        'sent_at',
    ];

    protected $casts = [
        'attempts' => 'integer',
        'last_attempted_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    /**
     * Admin user who initiated the dispatch.
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    /**
     * Generate a globally unique Email ID prefixed by recipient user type:
     * - subscriber => SID12548
     * - user       => UID12548
     * - admin      => AID12548
     */
    public static function generateUniqueEmailId(string $recipientType): string
    {
        $prefix = match (strtolower(trim($recipientType))) {
            self::TYPE_SUBSCRIBER => 'SID',
            self::TYPE_ADMIN => 'AID',
            default => 'UID',
        };

        for ($i = 0; $i < 25; $i++) {
            $digits = (string) random_int(10000, 99999);
            $candidate = $prefix . $digits;
            if (!self::where('email_id', $candidate)->exists()) {
                return $candidate;
            }
        }

        // Fallback to 7 digits if 5-digit namespace is crowded
        do {
            $digits = (string) random_int(1000000, 9999999);
            $candidate = $prefix . $digits;
        } while (self::where('email_id', $candidate)->exists());

        return $candidate;
    }

    /**
     * Human-readable label for recipient type.
     */
    public function getRecipientTypeLabelAttribute(): string
    {
        return match ($this->recipient_type) {
            self::TYPE_SUBSCRIBER => 'Subscriber',
            self::TYPE_ADMIN => 'Admin',
            default => 'User',
        };
    }
}
