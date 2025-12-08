<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Order;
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
        $thresholdDate = Carbon::now()->subMinutes(15);
        $cancelOrder = Order::where('status','pending')
                            ->where('payment_method','VNPAY')
                            ->orWhere('payment_method','momo')
                            ->where('created_at','<',$thresholdDate)
                            ->update([
                                'status'=>'canceled',
                                'updated_at' => Carbon::now()
                            ]);
        $this->info("✅ Hoàn tất. Đã hủy thành công $cancelOrder.");
        return Command::SUCCESS;
    }
}
