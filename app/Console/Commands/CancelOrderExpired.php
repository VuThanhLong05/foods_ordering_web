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
        //
        $this->info('Starting checking and cancel expired order without pay after 15 minutes');
        $thresholdDate = Carbon::now()->subMinutes(10);
        $orders = Order::whereHas('payment', function (Builder $query) use ($thresholdDate) {
            $query->where('status', false)->where('created_at', '<', $thresholdDate);
        })
            ->where('status', 'pending')
            ->get();
        foreach ($orders as $order) {
            $order->update([
                'status' => 'canceled',
                'updated_at' => Carbon::now()
            ]);
            broadcast(new OrderStatusUpdated($order));
        }
        $this->info("✅ Hoàn tất. Đã hủy thành công " . count($orders) . " đơn hàng.");
        return Command::SUCCESS;
    }
}
