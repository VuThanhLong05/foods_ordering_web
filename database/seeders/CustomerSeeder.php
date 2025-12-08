<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Chạy các hạt giống cơ sở dữ liệu.
     */
    public function run(): void
    {
        // 1. Xóa dữ liệu cũ (Tùy chọn, dùng để reset dữ liệu khi seed lại)
        // Nếu không có 'guest_cookie' là duy nhất, bạn có thể dùng truncate.
        // Tuy nhiên, việc tạo lại dữ liệu fake thường không cần truncate nếu nó không phải là dữ liệu chính.
        
        // 2. Tạo 50 bản ghi khách hàng sử dụng Factory
        Customer::factory()->count(50)->create();
        
        $this->command->info('Đã tạo 50 bản ghi khách hàng (customers) thành công!');
    }
}