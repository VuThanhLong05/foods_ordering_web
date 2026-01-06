<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Order;
use Illuminate\Console\Command;
use App\Events\Order\OrderStatusUpdated;
use Illuminate\Database\Eloquent\Builder;

class CancelOrderExpired extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cancel:orders-online-pay-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancel Expired Order ';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        
        $this->info('Starting checking and cancel expired order without pay after 15 minutes');
        $thresholdDate = Carbon::now()->subMinutes(10);
        
        $orders = Order::whereHas('payment', function (Builder $query) use ($thresholdDate) {
            $query->where('status', false)->where('created_at', '<', $thresholdDate);
        })
            ->where('status', 'pending')
            ->get();
        foreach ($orders as $order) {
            $oldStatus = $order->status;
            $order->update([
                'status' => 'canceled',
                'updated_at' => Carbon::now()
            ]);
            $notification = \App\Models\OrderNotification::create([
                'order_id'     => $order->id,
                'user_id'      => $order->user_id,
                'customer_id'  => $order->customer_id,
                'guest_cookie' => $order->customer?->guest_cookie,
                'type'         => 'order_status',
                'data' => [
                    'order_id'   => $order->id,
                    'code_order' => $order->code_order,
                    'old_status' => $oldStatus,
                    'new_status' => $order->status,
                    'message'    => "Đơn hàng #{$order->code_order} được quán: " .
                        match ($order->status) {
                            'pending'   => 'chờ xác nhận',
                            'confirmed' => 'đã xác nhận',
                            'finished'  => 'đã hoàn thành',
                            'canceled'  => 'đã hủy',
                            default     => $order->status,
                        },
                ],
            ]);
            broadcast(new OrderStatusUpdated($order, $notification->id));
        }
        $this->info("✅ Hoàn tất. Đã hủy thành công " . count($orders) . " đơn hàng.");
        return Command::SUCCESS;
    }
}
