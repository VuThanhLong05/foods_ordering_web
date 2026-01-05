<?php

namespace App\Events\Order;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Order $order;
    public int $notificationId;

    /**
     * @param Order $order
     * @param int   $notificationId  ID notification vừa tạo
     */
    public function __construct(Order $order, int $notificationId)
    {
        $this->order = $order->load([
            'payment',
            'customer',
        ]);

        $this->notificationId = $notificationId;
    }

    public function broadcastWith(): array
    {
        return [
            'notification_id' => $this->notificationId,

            'order' => [
                'id'         => $this->order->id,
                'code_order' => $this->order->code_order,
                'status'     => $this->order->status,
                'payment'    => $this->order->payment,
                // 'method'    => $this->order->payment?->method,
            ],

            'message' => "Đơn hàng #{$this->order->code_order} được quán: " .
                match ($this->order->status) {
                    'pending'   => 'chờ xác nhận',
                    'confirmed' => 'đã xác nhận',
                    'finished'  => 'đã hoàn thành',
                    'canceled'  => 'đã hủy',
                    default     => $this->order->status,
                },
        ];
    }

    public function broadcastOn(): array
    {
        $channels = [];

        // User login → PRIVATE channel
        if ($this->order->user_id) {
            $channels[] = new PrivateChannel(
                'orders.user.' . $this->order->user_id
            );
        }

        // Guest → PUBLIC channel + guest_cookie
        if ($this->order->customer?->guest_cookie) {
            $channels[] = new Channel(
                'orders.guest.' . $this->order->customer->guest_cookie
            );
        }

        // Admin
        $channels[] = new PrivateChannel('admin.orders');

        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'order.updated';
    }
}
