<?php

namespace App\Services;

use App\Models\ContactMessage;
use App\Models\Notification;
use Illuminate\Support\Str;

class NotificationService
{
    /**
     * Safely resolve a route URL without throwing if the route does not exist.
     */
    public static function safeRoute(string $name, mixed $params = []): ?string
    {
        try {
            return route($name, $params);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Register model event listeners for incoming administrative events.
     */
    public static function registerListeners(): void
    {
        ContactMessage::created(function (ContactMessage $item) {
            if (in_array($item->type, ['draft', 'sent'], true)) {
                return;
            }

            $subject = $item->subject ?: ($item->service_type ?: 'General Inquiry');
            $email = $item->email ?: 'no email provided';
            $phone = $item->phone ? " (Phone: {$item->phone})" : '';
            $excerpt = Str::limit(trim(strip_tags((string) $item->message)), 220);

            Notification::record([
                'user_id' => null,
                'type' => 'inquiry',
                'title' => "New Message from {$item->name}",
                'message' => "{$item->name} ({$email}){$phone} sent a new inquiry regarding \"{$subject}\". Message preview: \"{$excerpt}\" Open the inbox to review the full message and reply.",
                'action_url' => self::safeRoute('admin.messages.show', $item->id),
                'icon' => 'mail',
                'color' => 'indigo',
                'data' => [
                    'inquiry_id' => $item->id,
                    'sender_email' => $item->email,
                    'subject' => $subject,
                ],
            ]);
        });
    }
}
