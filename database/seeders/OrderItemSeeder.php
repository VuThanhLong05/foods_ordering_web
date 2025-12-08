<?php

namespace Database\Seeders;

use App\Models\OrderItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OrderItemSeeder extends Seeder
{
    /**
     * Chạy các hạt giống cơ sở dữ liệu.
     */
    public function run(): void
    {

        // Vô hiệu hóa và kích hoạt lại khóa ngoại nếu cần truncate
        Schema::disableForeignKeyConstraints();
        // Xóa dữ liệu cũ (Tùy chọn)
        // OrderItem::truncate(); 
        Schema::enableForeignKeyConstraints();

        // Tạo 300 bản ghi chi tiết đơn hàng
        OrderItem::factory()->count(300)->create();
        
        $this->command->info('Đã tạo 300 bản ghi chi tiết đơn hàng (order_items) thành công!');
    }
}