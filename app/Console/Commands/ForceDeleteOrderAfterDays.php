<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;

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
    protected $description = 'Force delete order after deleted 30 days ';

    /**
     * Execute the console command.
     */
    public function handle()
    {
         $thresholdDate = Carbon::now()->subMinutes(30);
        $this->info('Starting checking and force delete finished order after 30 days ');
       $deleteOrder = Order::where('deleted_at','<',$thresholdDate)
                            ->forceDelete();
        $this->info("✅ Hoàn tất. Đã xóa đơn hàng thành công $deleteOrder.");
        return Command::SUCCESS;
    }
}
