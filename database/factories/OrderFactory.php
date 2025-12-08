<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    /**
     * Tên của model tương ứng.
     */
    protected $model = Order::class;

    /**
     * Định nghĩa trạng thái mặc định của model.
     */
    public function definition(): array
    {
        // 1. Lấy khóa ngoại ngẫu nhiên
        $customerId = Customer::inRandomOrder()->first()?->id;
        $promotionId = Promotion::inRandomOrder()->first()?->id;
        $userId = User::where('role', 'admin')->inRandomOrder()->first()?->id; // Admin/Staff tạo đơn

        // 2. Tính toán giá trị tiền tệ ngẫu nhiên
        $subtotal = $this->faker->numberBetween(50000, 500000) / 100 * 100; // Làm tròn 100s
        $discount = $this->faker->randomFloat(2, 0, $subtotal * 0.2); // Giảm giá tối đa 20%
        $total = $subtotal - $discount;
        
        // 3. Thời gian
        $placedAt = $this->faker->dateTimeBetween('-1 year', 'now');
        $pickupTime = $this->faker->optional(0.5)->dateTimeBetween($placedAt, '+1 week'); // 50% có pickup time
        
        // 4. Trạng thái
        $status = $this->faker->randomElement(['pending', 'confirmed', 'finished', 'canceled']);
        
        return [
            'user_id' => $userId, 
            'customer_id' => $customerId, // Giả định đã có Customer seeds
            'promotion_id' => $promotionId, // Giả định đã có Promotion seeds
            
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            
            'payment_method' => $this->faker->randomElement(['cash', 'momo','vnpay']),
            'status' => $status,
            'note' => $this->faker->optional(0.3)->sentence,
            'payment_status'=>$this->faker->boolean(50),
            'pickup_time' => $pickupTime,
            'placed_at' => $placedAt,
            'created_at' => $placedAt,
            'updated_at' => $this->faker->dateTimeBetween($placedAt, 'now'),
        ];
    }
}