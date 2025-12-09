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
        $paymentMethods = [
            'cash',
            'momo',
            'vnpay'
        ];


        // Định nghĩa thời gian thanh toán
        $createdAt = $this->faker->dateTimeBetween('-1 year', 'now');
        $paidAt = null;

        $status = $this->faker->boolean(80) ; // Tăng xác suất paid lên 80%

        if ($status === 'paid') {
            // Nếu thành công, paid_at phải sau created_at
            $paidAt = Carbon::parse($createdAt)->addDays($this->faker->numberBetween(0, 5));
        }

        return [
            // Loại bỏ 'order_id' khỏi đây. Nó sẽ được tự động điền bởi Seeder thông qua has().
            
            // Số tiền ngẫu nhiên từ 100,000 đến 10,000,000 (decimal 12,2)
            // LƯU Ý: Giá trị này nên khớp với total_amount của Order, nhưng sẽ được xử lý trong Seeder.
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