<?php

namespace App\Jobs;

use App\Mail\CustomBroadcastMail;
use App\Models\EmailDispatch;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SendCustomEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $emailDispatchId;

    /**
     * Explicit single run per dispatch; retries are tracked via EmailDispatch::attempts and Resend.
     */
    public int $tries = 1;

    public int $timeout = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(int $emailDispatchId)
    {
        $this->emailDispatchId = $emailDispatchId;
    }

    /**
     * Execute the queued job.
     */
    public function handle(): void
    {
        $dispatch = EmailDispatch::find($this->emailDispatchId);

        if (!$dispatch || $dispatch->status === EmailDispatch::STATUS_SEND) {
            return;
        }

        $dispatch->attempts = ($dispatch->attempts ?? 0) + 1;
        $dispatch->last_attempted_at = now();

        $email = trim((string) $dispatch->recipient_email);

        // 1. Validate email syntax first (Wrong Email -> failed)
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $dispatch->status = EmailDispatch::STATUS_FAILED;
            $dispatch->error_message = 'Invalid email address format.';
            $dispatch->save();
            return;
        }

        $domain = Str::after($email, '@');
        $mailer = config('mail.default');

        // 2. For SMTP transport, detect strictly invalid/non-routable recipient domains as Failed (Wrong Email)
        if ($mailer === 'smtp') {
            $reservedSuffixes = ['.local', '.localhost', '.invalid', '.test', '.example'];
            foreach ($reservedSuffixes as $suffix) {
                if (Str::endsWith(strtolower($domain), $suffix)) {
                    $dispatch->status = EmailDispatch::STATUS_FAILED;
                    $dispatch->error_message = "Non-routable email domain ({$domain}).";
                    $dispatch->save();
                    return;
                }
            }

            // Only flag missing MX/A record when public DNS itself is confirmed reachable
            if (function_exists('checkdnsrr') && @checkdnsrr('gmail.com', 'MX')) {
                if (!@checkdnsrr($domain, 'MX') && !@checkdnsrr($domain, 'A') && !@checkdnsrr($domain, 'AAAA')) {
                    $dispatch->status = EmailDispatch::STATUS_FAILED;
                    $dispatch->error_message = "Recipient domain '{$domain}' does not exist or has no mail server (MX/A) record.";
                    $dispatch->save();
                    return;
                }
            }
        }

        // 3. Dispatch email via Laravel Mail
        try {
            Mail::to($email, $dispatch->recipient_name)->send(new CustomBroadcastMail($dispatch));

            $dispatch->status = EmailDispatch::STATUS_SEND;
            $dispatch->error_message = null;
            $dispatch->sent_at = now();
            $dispatch->save();
        } catch (\Throwable $e) {
            $message = $e->getMessage();

            if ($this->isInvalidRecipientError($e, $message)) {
                $dispatch->status = EmailDispatch::STATUS_FAILED;
            } else {
                // Transport / connection / server / auth / temporary failure -> Unsend (Resendable)
                $dispatch->status = EmailDispatch::STATUS_UNSEND;
            }

            $dispatch->error_message = Str::limit($message, 1000);
            $dispatch->save();

            Log::warning("SendCustomEmailJob [{$dispatch->email_id}] ({$email}) marked '{$dispatch->status}': {$message}");
        }
    }

    /**
     * Determine whether the exception indicates an invalid/bad recipient address (Failed)
     * rather than a mail server / connectivity issue (Unsend).
     */
    protected function isInvalidRecipientError(\Throwable $e, string $message): bool
    {
        $className = strtolower(get_class($e));
        if (str_contains($className, 'rfccompliance')) {
            return true;
        }

        $needle = strtolower($message);
        $recipientErrors = [
            'does not comply with addr-spec',
            'invalid address',
            'invalid recipient',
            'recipient address rejected',
            'user unknown',
            'unknown user',
            'no such user',
            'mailbox unavailable',
            'mailbox not found',
            'address not found',
            'domain not found',
            'unrouteable address',
            '550 ',
            '550-',
            '551 ',
            '553 ',
            '501 ',
        ];

        foreach ($recipientErrors as $pattern) {
            if (str_contains($needle, $pattern)) {
                return true;
            }
        }

        return false;
    }
}
