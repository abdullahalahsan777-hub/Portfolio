<?php

namespace App\Jobs;

use App\Events\NotificationCreated;
use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RecordNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var array<string, mixed>
     */
    public array $attributes;

    public int $tries = 3;

    public int $maxExceptions = 3;

    public function __construct(array $attributes)
    {
        $this->attributes = $attributes;
    }

    public function handle(): void
    {
        try {
            $notification = Notification::create([
                'user_id' => $this->attributes['user_id'] ?? null,
                'type' => $this->attributes['type'] ?? 'general',
                'title' => $this->attributes['title'] ?? 'Notification',
                'message' => $this->attributes['message'] ?? '',
                'action_url' => $this->attributes['action_url'] ?? null,
                'icon' => $this->attributes['icon'] ?? 'bell',
                'color' => $this->attributes['color'] ?? 'indigo',
                'read' => null,
                'data' => $this->attributes['data'] ?? null,
            ]);

            try {
                event(new NotificationCreated($notification));
            } catch (\Throwable $broadcastException) {
                Log::info('Queued notification broadcast skipped: ' . $broadcastException->getMessage());
            }
        } catch (\Throwable $e) {
            Log::error('Failed to execute RecordNotificationJob: ' . $e->getMessage(), [
                'attributes' => $this->attributes,
            ]);
            throw $e;
        }
    }
}
