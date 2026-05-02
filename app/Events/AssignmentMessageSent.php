<?php

namespace App\Events;

use App\Models\AssignmentFeedback;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AssignmentMessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $assignment;

    /**
     * Create a new event instance.
     */
    public function __construct(AssignmentFeedback $message)
    {
        $this->message = $message->load(['student', 'trainer', 'assignment']);
        $this->assignment = $message->assignment;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('assignment.' . $this->assignment->id),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'assignment_id' => $this->message->assignment_id,
            'message' => $this->message->feedback,
            'message_type' => $this->message->message_type,
            'sender_type' => $this->message->sender_type,
            'sender_name' => $this->message->sender_name,
            'sender_avatar' => $this->message->sender_avatar,
            'created_at' => $this->message->created_at->toISOString(),
            'formatted_time' => $this->message->created_at->format('M j, Y g:i A'),
        ];
    }
}
