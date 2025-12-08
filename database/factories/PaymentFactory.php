<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Order; // Cần Model Order để lấy order_id
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PaymentFactory extends Factory
{
    /**
     * Tên Model tương ứng với Factory.
     */
    protected $model = Payment::class;

    /**
     * Định nghĩa các giá trị mặc định cho Model.
     */
    public function definition(): array
    {
        // Danh sách phương thức thanh toán giả
        $paymentMethods = ['Bank Transfer', 'Credit Card', 'Cash on Delivery', 'E-Wallet'];
        
        // Trạng thái thanh toán (thường chỉ thanh toán thành công mới có bản ghi payments)
        $paymentStatuses = ['completed', 'failed', 'pending'];
        
        // Định nghĩa thời gian thanh toán
        $createdAt = $this->faker->dateTimeBetween('-1 year', 'now');
        $paidAt = null;

        $status = $this->faker->randomElement($paymentStatuses);

        if ($status === 'completed') {
            // Nếu thành công, paid_at phải sau created_at
            $paidAt = Carbon::parse($createdAt)->addDays($this->faker->numberBetween(0, 5));
        }

        return [
            // Lấy ngẫu nhiên một Order ID đã tồn tại
            'order_id' => Order::factory(), 
            
            // Số tiền ngẫu nhiên từ 100,000 đến 10,000,000 (decimal 12,2)
            'amount' => $this->faker->randomFloat(2, 100000, 10000000), 
            
            'method' => $this->faker->randomElement($paymentMethods),
            
            // Tạo ID giao dịch giả
            'transaction_id' => Str::random(20), 
            
            'status' => $status,
            
            'paid_at' => $paidAt,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }
}