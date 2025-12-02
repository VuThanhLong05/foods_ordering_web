<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PromotionFactory extends Factory
{
    public function definition()
    {
        $type = $this->faker->randomElement(['percent', 'fixed']);

        return [
            // 1. Thông tin quản trị & nhận diện
            'name' => 'Khuyến mãi ' . $this->faker->word(),
            'code' => strtoupper(Str::random(8)), // Mã giảm giá unique
            'description' => $this->faker->sentence(),

            // 2. Logic tính toán
            'type' => $type,
            'value' => $type === 'percent'
                ? $this->faker->numberBetween(5, 50)        // 5% - 50%
                : $this->faker->randomFloat(2, 10000, 200000), // 10k - 200k

            'max_discount_amount' => $type === 'percent'
                ? $this->faker->randomFloat(2, 20000, 200000) // Áp dụng cho loại %
                : null,

            // 3. Điều kiện áp dụng
            'min_order_amount' => $this->faker->randomFloat(2, 0, 500000),

            // 4. Giới hạn sử dụng
            'usage_limit' => $this->faker->randomElement([null, 100, 500, 1000]),
            'usage_limit_per_user' => $this->faker->randomElement([null, 1, 3, 5]),
            'used_count' => 0,

            // 5. Thời gian & trạng thái
            'starts_at' => $this->faker->dateTimeBetween('-10 days', 'now'),
            'ends_at'   => $this->faker->dateTimeBetween('now', '+30 days'),
            'active'    => $this->faker->boolean(80), // 80% là active

            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
