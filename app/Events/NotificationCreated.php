<?php

namespace App\Events;

use App\Models\Notification;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Notification $notification;

    public function __construct(Notification $notification)
    {
        $this->notification = $notification->load('user');
    }

    /**
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        $channels = [new Channel('notifications')];

        if ($this->notification->user_id) {
            $channels[] = new Channel('notifications.' . $this->notification->user_id);
        }

        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'notification.created';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->notification->id,
            'user_id' => $this->notification->user_id,
            'user_name' => $this->notification->user ? $this->notification->user->name : 'System',
            'user_avatar' => $this->notification->user && $this->notification->user->avatar ? asset($this->notification->user->avatar) : null,
            'type' => $this->notification->type,
            'title' => $this->notification->title,
            'message' => $this->notification->message,
            'action_url' => $this->notification->action_url,
            'icon' => $this->notification->icon,
            'color' => $this->notification->color,
            'read' => $this->notification->read,
            'is_read' => false,
            'created_at_human' => $this->notification->created_at->diffForHumans(),
            'created_at' => $this->notification->created_at->format('M d, Y h:i A'),
        ];
    }
}
