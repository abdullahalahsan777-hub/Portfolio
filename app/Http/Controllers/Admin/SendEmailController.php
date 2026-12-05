<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendCustomEmailJob;
use App\Mail\CustomBroadcastMail;
use App\Models\EmailDispatch;
use App\Models\Notification;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SendEmailController extends Controller
{
    /**
     * Display the Send Email history list & queue controls.
     */
    public function index(Request $request): View
    {
        $query = EmailDispatch::with('sender');

        if ($search = trim((string) $request->get('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('email_id', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhere('recipient_email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $statusFilter = $request->get('status', 'all');
        if (in_array($statusFilter, [EmailDispatch::STATUS_SEND, EmailDispatch::STATUS_UNSEND, EmailDispatch::STATUS_FAILED], true)) {
            $query->where('status', $statusFilter);
        }

        $typeFilter = $request->get('recipient_type', 'all');
        if (in_array($typeFilter, [EmailDispatch::TYPE_SUBSCRIBER, EmailDispatch::TYPE_USER, EmailDispatch::TYPE_ADMIN], true)) {
            $query->where('recipient_type', $typeFilter);
        }

        $perPage = (int) $request->get('per_page', 15);
        if (!in_array($perPage, [10, 15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        $dispatches = $query->latest()->paginate($perPage)->withQueryString();

        $totalDispatches = EmailDispatch::count();
        $sentCount = EmailDispatch::where('status', EmailDispatch::STATUS_SEND)->count();
        $unsendCount = EmailDispatch::where('status', EmailDispatch::STATUS_UNSEND)->count();
        $failedCount = EmailDispatch::where('status', EmailDispatch::STATUS_FAILED)->count();

        $pendingQueueCount = Schema::hasTable('jobs')
            ? DB::table('jobs')->count()
            : 0;

        $this->data['dispatches'] = $dispatches;
        $this->data['totalDispatches'] = $totalDispatches;
        $this->data['sentCount'] = $sentCount;
        $this->data['unsendCount'] = $unsendCount;
        $this->data['failedCount'] = $failedCount;
        $this->data['pendingQueueCount'] = $pendingQueueCount;
        $this->data['search'] = $search;
        $this->data['statusFilter'] = $statusFilter;
        $this->data['typeFilter'] = $typeFilter;
        $this->data['perPage'] = $perPage;

        return view('admin.send-email.index', $this->data);
    }

    /**
     * Show the separated Compose Campaign Email page.
     */
    public function create(): View
    {
        $this->data['audienceCatalog'] = $this->buildRecipientCatalog();

        return view('admin.send-email.create', $this->data);
    }

    /**
     * Queue emails for all checked recipients via Laravel Jobs Queue.
     */
    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'audience_group' => 'required|in:subscribers,users,admins,all',
            'recipients'     => 'required|array|min:1',
            'recipients.*'   => 'required|string|max:100',
            'subject'        => 'required|string|max:255',
            'body'           => 'required|string',
        ], [
            'recipients.required' => 'Please keep at least one recipient checked before sending.',
            'recipients.min'      => 'Please select at least one email recipient.',
            'body.required'       => 'Please write the email content in the editor.',
        ]);

        // Strip script tags while keeping Summernote rich HTML styling
        $cleanBody = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $validated['body']) ?? $validated['body'];
        $plainText = trim(strip_tags($cleanBody));
        if ($plainText === '' && !str_contains($cleanBody, '<img')) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['body' => 'Email body cannot be empty.']);
        }

        $resolvedRecipients = $this->resolveCheckedTokens($validated['recipients']);

        if ($resolvedRecipients->isEmpty()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['recipients' => 'No valid recipients matched your selection.']);
        }

        $queuedCount = 0;
        $senderId = Auth::id();

        foreach ($resolvedRecipients as $recipient) {
            $dispatch = EmailDispatch::create([
                'email_id'         => EmailDispatch::generateUniqueEmailId($recipient['type']),
                'recipient_type'   => $recipient['type'],
                'recipient_ref_id' => $recipient['ref_id'],
                'recipient_name'   => $recipient['name'],
                'recipient_email'  => $recipient['email'],
                'audience_group'   => $validated['audience_group'],
                'subject'          => trim($validated['subject']),
                'body_html'        => $cleanBody,
                'status'           => EmailDispatch::STATUS_UNSEND,
                'attempts'         => 0,
                'sent_by'          => $senderId,
            ]);

            SendCustomEmailJob::dispatch($dispatch->id);
            $queuedCount++;
        }

        Notification::record([
            'user_id'    => $senderId,
            'type'       => 'email',
            'title'      => "Email Broadcast Queued ({$queuedCount})",
            'message'    => "Queued '{$validated['subject']}' for {$queuedCount} recipient(s) via background Jobs Queue.",
            'action_url' => route('admin.send-email.index'),
            'icon'       => 'send',
            'color'      => 'cyan',
        ]);

        flash()->success("{$queuedCount} email(s) dispatched to the Jobs Queue for delivery.");

        return redirect()->route('admin.send-email.index');
    }

    /**
     * Re-queue a single Unsend email record.
     */
    public function resend(EmailDispatch $emailDispatch): RedirectResponse
    {
        if ($emailDispatch->status === EmailDispatch::STATUS_SEND) {
            flash()->info("Email {$emailDispatch->email_id} was already sent.");
            return redirect()->back();
        }

        if ($emailDispatch->status === EmailDispatch::STATUS_FAILED) {
            flash()->warning("Email {$emailDispatch->email_id} failed due to an invalid/wrong email address.");
            return redirect()->back();
        }

        SendCustomEmailJob::dispatch($emailDispatch->id);

        flash()->success("Email {$emailDispatch->email_id} ({$emailDispatch->recipient_email}) re-queued for sending.");

        return redirect()->back();
    }

    /**
     * Re-queue all remaining Unsend email records.
     */
    public function resendAll(): RedirectResponse
    {
        $unsendItems = EmailDispatch::where('status', EmailDispatch::STATUS_UNSEND)->get();

        if ($unsendItems->isEmpty()) {
            flash()->info('No Unsend emails remain to resend.');
            return redirect()->back();
        }

        foreach ($unsendItems as $item) {
            SendCustomEmailJob::dispatch($item->id);
        }

        flash()->success("{$unsendItems->count()} Unsend email(s) re-queued into Jobs Queue.");

        return redirect()->back();
    }

    /**
     * Run pending Laravel queue jobs on demand from the UI.
     */
    public function processQueue(): RedirectResponse
    {
        @set_time_limit(180);

        try {
            $pendingBefore = Schema::hasTable('jobs') ? DB::table('jobs')->count() : 0;

            Artisan::call('queue:work', [
                '--stop-when-empty' => true,
                '--tries'           => 1,
                '--timeout'         => 60,
                '--memory'          => 128,
            ]);

            $pendingAfter = Schema::hasTable('jobs') ? DB::table('jobs')->count() : 0;
            $processed = max(0, $pendingBefore - $pendingAfter);

            flash()->success("Queue Worker finished: {$processed} job(s) processed. Remaining queued: {$pendingAfter}.");
        } catch (\Throwable $e) {
            flash()->danger('Queue worker error: ' . $e->getMessage());
        }

        return redirect()->back();
    }

    /**
     * Single page preview for an individual email dispatch record.
     */
    public function show(EmailDispatch $emailDispatch): View
    {
        $emailDispatch->load('sender');

        $this->data['dispatch'] = $emailDispatch;

        return view('admin.send-email.show', $this->data);
    }

    /**
     * Render the exact raw HTML email design as delivered to the recipient.
     */
    public function render(EmailDispatch $emailDispatch): string
    {
        $emailDispatch->load('sender');

        return (new CustomBroadcastMail($emailDispatch))->render();
    }

    /**
     * Delete an email dispatch log record.
     */
    public function destroy(EmailDispatch $emailDispatch): RedirectResponse
    {
        $emailId = $emailDispatch->email_id;
        $emailDispatch->delete();

        flash()->success("Email record {$emailId} removed from history.");

        return redirect()->route('admin.send-email.index');
    }

    /**
     * Optional AJAX JSON endpoint for fresh audience list lookup.
     */
    public function recipients(Request $request): JsonResponse
    {
        $group = $request->get('group', 'all');
        $catalog = $this->buildRecipientCatalog();

        return response()->json([
            'group' => $group,
            'items' => $catalog[$group] ?? $catalog['all'],
        ]);
    }

    /**
     * Build clean grouped recipient datasets for Subscribers, Users, Admins, and All.
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    protected function buildRecipientCatalog(): array
    {
        $subscribers = Subscriber::orderByDesc('id')->get()->map(function (Subscriber $sub) {
            return [
                'token'      => 'subscriber:' . $sub->id,
                'id'         => $sub->id,
                'code_hint'  => 'SID' . str_pad((string) $sub->id, 5, '0', STR_PAD_LEFT),
                'type'       => EmailDispatch::TYPE_SUBSCRIBER,
                'type_label' => 'Subscriber',
                'name'       => $sub->display_name,
                'email'      => trim((string) $sub->email),
                'badge'      => ucfirst($sub->status ?: 'active'),
            ];
        })->values();

        $users = User::whereNotIn('role', ['admin', 'superadmin'])
            ->orderByDesc('id')
            ->get()
            ->map(function (User $u) {
                return [
                    'token'      => 'user:' . $u->id,
                    'id'         => $u->id,
                    'code_hint'  => 'UID' . str_pad((string) $u->id, 5, '0', STR_PAD_LEFT),
                    'type'       => EmailDispatch::TYPE_USER,
                    'type_label' => 'User',
                    'name'       => $u->name,
                    'email'      => trim((string) $u->email),
                    'badge'      => ucfirst($u->role ?: 'user'),
                ];
            })->values();

        $admins = User::whereIn('role', ['admin', 'superadmin'])
            ->orderByDesc('id')
            ->get()
            ->map(function (User $u) {
                return [
                    'token'      => 'admin:' . $u->id,
                    'id'         => $u->id,
                    'code_hint'  => 'AID' . str_pad((string) $u->id, 5, '0', STR_PAD_LEFT),
                    'type'       => EmailDispatch::TYPE_ADMIN,
                    'type_label' => 'Admin',
                    'name'       => $u->name,
                    'email'      => trim((string) $u->email),
                    'badge'      => $u->isSuperAdmin() ? 'Super Admin' : 'Admin',
                ];
            })->values();

        // Deduplicate combined list by lowercase email, prioritizing Admin > User > Subscriber
        $seen = [];
        $all = collect();
        foreach ($admins->concat($users)->concat($subscribers) as $item) {
            $emailKey = strtolower($item['email']);
            if ($emailKey === '' || isset($seen[$emailKey])) {
                continue;
            }
            $seen[$emailKey] = true;
            $all->push($item);
        }

        return [
            'subscribers' => $subscribers->all(),
            'users'       => $users->all(),
            'admins'      => $admins->all(),
            'all'         => $all->values()->all(),
        ];
    }

    /**
     * Resolve checked tokens (`type:id`) against authoritative DB records and deduplicate by email.
     *
     * @param array<int, string> $tokens
     * @return Collection<int, array<string, mixed>>
     */
    protected function resolveCheckedTokens(array $tokens): Collection
    {
        $resolved = collect();
        $seenEmails = [];

        foreach ($tokens as $token) {
            if (!str_contains($token, ':')) {
                continue;
            }

            [$type, $rawId] = explode(':', $token, 2);
            $id = (int) $rawId;
            if ($id <= 0) {
                continue;
            }

            $record = null;
            if ($type === EmailDispatch::TYPE_SUBSCRIBER) {
                $sub = Subscriber::find($id);
                if ($sub) {
                    $record = [
                        'type'   => EmailDispatch::TYPE_SUBSCRIBER,
                        'ref_id' => $sub->id,
                        'name'   => $sub->display_name,
                        'email'  => trim((string) $sub->email),
                    ];
                }
            } elseif ($type === EmailDispatch::TYPE_USER) {
                $user = User::whereNotIn('role', ['admin', 'superadmin'])->find($id);
                if ($user) {
                    $record = [
                        'type'   => EmailDispatch::TYPE_USER,
                        'ref_id' => $user->id,
                        'name'   => $user->name,
                        'email'  => trim((string) $user->email),
                    ];
                }
            } elseif ($type === EmailDispatch::TYPE_ADMIN) {
                $admin = User::whereIn('role', ['admin', 'superadmin'])->find($id);
                if ($admin) {
                    $record = [
                        'type'   => EmailDispatch::TYPE_ADMIN,
                        'ref_id' => $admin->id,
                        'name'   => $admin->name,
                        'email'  => trim((string) $admin->email),
                    ];
                }
            }

            if (!$record || $record['email'] === '') {
                continue;
            }

            $key = strtolower($record['email']);
            if (isset($seenEmails[$key])) {
                continue;
            }

            $seenEmails[$key] = true;
            $resolved->push($record);
        }

        return $resolved;
    }
}
