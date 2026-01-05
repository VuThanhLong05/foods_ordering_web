<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;

class DeleteOrderAfterDays extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-order-after-days';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deleting finished order after 30 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $thresholdDate = Carbon::now()->subDays(30);
        $this->info('Starting checking and delete finished order after 30 days ');
        $deleteOrder = Order::where(function($query)
                            use($thresholdDate){
                                $query->Where('status','finished')->orWhere('status','canceled');
                            })
                            ->where('updated_at','<',$thresholdDate)
                            ->delete();
                            
        $this->info("✅ Hoàn tất. Đã xóa đơn hàng thành công $deleteOrder.");
        return Command::SUCCESS;
    }
}
