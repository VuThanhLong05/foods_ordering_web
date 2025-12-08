<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Order;
use Illuminate\Console\Command;

class ForceDeleteOrderAfterDays extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:force-delete-order-after-days';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Force delete order after 30 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
         $thresholdDate = Carbon::now()->subMinutes(30);
        $this->info('Starting checking and delete finished order after 30 days ');
        $deleteOrder = Order::where('status','finished')
                            ->Where('payment_status',true)
                            ->where('deleted_at','<',$thresholdDate)
                            ->forceDelete();
        $this->info("✅ Hoàn tất. Đã xóa đơn hàng thành công $deleteOrder.");
        return Command::SUCCESS;
    }
}
