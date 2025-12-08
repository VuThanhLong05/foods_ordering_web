<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Customer;
use App\Models\FoodItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    /**
     * Chạy seed cho database.
     */
    public function run(): void
    {
        // Kiểm tra xem đã có dữ liệu Customer và FoodItem chưa
        if (Customer::count() == 0 || FoodItem::count() == 0) {
             // Cần đảm bảo các seeder của Customer và FoodItem đã chạy trước đó
             $this->command->warn('Vui lòng chạy CustomerSeeder và FoodItemSeeder trước OrderSeeder.');
             return; 
        }

        // Tạo 100 đơn hàng mẫu
        Order::factory()
            ->count(100)
            ->create()
            ->each(function (Order $order) {
                // Tạo ngẫu nhiên 1 đến 5 Order Items cho mỗi Order
                $itemCount = rand(1, 5); 
                $foodItems = FoodItem::inRandomOrder()->take($itemCount)->get();
                
                $items = [];
                foreach ($foodItems as $foodItem) {
                    $quantity = rand(1, 4);
                    $price = $foodItem->price;
                    $total = $price * $quantity;

                    $items[] = [
                        'order_id' => $order->id,
                        'food_item_id' => $foodItem->id,
                        'name' => $foodItem->name, // Snapshot tên món ăn
                        'quantity' => $quantity,
                        'price' => $price, // Snapshot giá
                        'total' => $total,
                        'created_at' => $order->created_at,
                        'updated_at' => $order->updated_at,
                    ];
                }

                // Lưu tất cả Order Items vào database
                DB::table('order_items')->insert($items);
            });
            
        $this->command->info('Đã tạo thành công 100 đơn hàng mẫu cùng với Order Items.');
    }
}