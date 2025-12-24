<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class OrderStatusUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order->load([
            'payment',
            'customer',
        ]);
    }

    public function broadcastOn(): array
    {
        $channels = [];

        if ($this->order->user_id) {
            $channels[] = new PrivateChannel('orders.user.' . $this->order->user_id);
        }

        if ($this->order->customer_id) {
            //Guest dùng PUBLIC channel
            $channels[] = new Channel('orders.guest.' . $this->order->customer_id);
        }

        $channels[] = new PrivateChannel('admin.orders');

        return array_filter($channels);
    }

    public function broadcastAs(): string
    {
        return 'order.updated';
    }
}
