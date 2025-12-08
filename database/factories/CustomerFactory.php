<?php

namespace Database\Factories;

use App\Models\Customer; // Đảm bảo Model Customer tồn tại
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CustomerFactory extends Factory
{
    /**
     * Tên Model tương ứng với Factory.
     *
     * @var string
     */
    protected $model = Customer::class;

    /**
     * Định nghĩa các giá trị mặc định cho Model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // id: Tự động tăng (không cần fake)
            
            'guest_cookie' => Str::random(32), // Tạo một chuỗi ngẫu nhiên 32 ký tự cho cookie
            
            'name' => $this->faker->name(),
            
            'phone' => $this->faker->e164PhoneNumber(), // Định dạng số điện thoại quốc tế
            
            'email' => $this->faker->unique()->safeEmail(), // Email duy nhất
            
            // created_at & updated_at: Carbon tự động xử lý (không cần fake)
        ];
    }
}