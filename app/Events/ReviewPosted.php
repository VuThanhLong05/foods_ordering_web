<?php

namespace App\Events;

use App\Models\Review;
use Illuminate\Support\Facades\Log;
use Illuminate\Broadcasting\Channel;
use App\Http\Resources\ReviewResource;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class ReviewPosted implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $review;

    /**
     * Create a new event instance.
     */
    public function __construct(Review $review)
    {
        $this->review = (new ReviewResource($review->load(['customer', 'user', 'foodItem.category'])))->resolve();
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {

        return [
            new Channel('reviewFood.'. $this->review['food_item_id']),
            new PrivateChannel('admin.reviews'),
        ];
    }
    public function broadcastAs()
    {
        return 'review.posted';
    }
}
