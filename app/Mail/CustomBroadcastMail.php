<?php

namespace App\Mail;

use App\Models\EmailDispatch;
use App\Models\SiteSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CustomBroadcastMail extends Mailable
{
    use Queueable, SerializesModels;

    public EmailDispatch $dispatch;

    /**
     * Create a new message instance.
     */
    public function __construct(EmailDispatch $dispatch)
    {
        $this->dispatch = $dispatch;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->dispatch->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $siteName = SiteSetting::get(
            'site_name',
            SiteSetting::get('site_title', config('app.name', 'Portfolio Studio'))
        );

        return new Content(
            view: 'emails.custom-broadcast',
            with: [
                'dispatch'   => $this->dispatch,
                'siteName'   => $siteName,
                'websiteUrl' => url('/'),
                'senderName' => optional($this->dispatch->sender)->name ?? $siteName,
                'sentAt'     => ($this->dispatch->sent_at ?? $this->dispatch->created_at ?? now())->format('M d, Y • h:i A T'),
            ],
        );
    }
}
