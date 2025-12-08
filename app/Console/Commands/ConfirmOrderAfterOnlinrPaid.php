<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Order;
class ConfirmOrderAfterOnlinrPaid extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'confirm:orders-with-online-payment_method';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Confirm order after being paid with online payment method';

    /**
     * Execute the console command.
     */
    public function handle()
    {
         $this->info('Starting checking and confirm order after being paid ');
        $confirmOrder = Order::where('status','pending')
                            ->where('payment_method','vnpay')
                            ->orWhere('payment_method','momo')
                            ->Where('payment_status',true)
                            ->update([
                                'status'=>'confirmed',
                                'updated_at' => Carbon::now()
                            ]);
        $this->info("✅ Hoàn tất. Đã xác nhận đơn hàng thành công $confirmOrder.");
        return Command::SUCCESS;
    }
}
