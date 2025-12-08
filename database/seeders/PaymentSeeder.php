<?php

namespace Database\Seeders;

use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Chạy các hạt giống cơ sở dữ liệu.
     */
    public function run(): void
    {
        // 1. Xóa dữ liệu cũ (Tùy chọn)
        // Payment::truncate(); 
        
        // 2. Tạo 100 bản ghi thanh toán sử dụng Factory
        // Lưu ý: Factory sẽ tự động tạo Order nếu Order::factory() được gọi và Order Seeder chưa chạy.
        Payment::factory()->count(100)->create();
        
        $this->command->info('Đã tạo 100 bản ghi thanh toán (payments) thành công!');
    }
}