<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Customer; // Import Customer
use App\Models\FoodItem; // Import FoodItem

class OrderSeeder extends Seeder
{
    /**
     * Chạy các hạt giống cơ sở dữ liệu.
     */
    public function run(): void
    {
        // 1. Kiểm tra dữ liệu đầu vào (Như logic bạn yêu cầu)
        if (Customer::count() == 0 || FoodItem::count() == 0) {
             $this->command->warn('Vui lòng chạy CustomerSeeder và FoodItemSeeder trước OrderSeeder.');
             return; 
        }

        // Tối ưu: Lấy tất cả Food Items một lần để sử dụng trong vòng lặp thay vì query trong loop
        $allFoodItems = FoodItem::all();

        // 2. Tạo 100 Orders
        Order::factory()
            ->count(100)
            // Fix lỗi SQLSTATE[22007] cũ: Đảm bảo status là số nguyên (0 hoặc 1)
            ->has(Payment::factory()->state(function (array $attributes) {
                return [
                    'status' => (rand(1, 10) > 1) ? 1 : 0, 
                ];
            }), 'payment') 
            ->create()
            // 3. SỬA LỖI: Gộp tất cả logic vào MỘT hàm each duy nhất
            ->each(function (Order $order) use ($allFoodItems) {
                
                // A. Logic cập nhật Payment
                if ($order->payment) {
                    $order->payment->update(['amount' => $order->total]);
                }
                
                // B. Logic tạo Order Items
                $itemCount = rand(1, 5); 
                
                // Lấy ngẫu nhiên từ collection đã load sẵn (nhanh hơn query DB nhiều lần)
                // Nếu muốn query trực tiếp như bạn viết, dùng: FoodItem::inRandomOrder()->take($itemCount)->get();
                $foodItems = $allFoodItems->random(min($itemCount, $allFoodItems->count()));
                
                $items = [];
                foreach ($foodItems as $foodItem) {
                    $quantity = rand(1, 4);
                    $price = $foodItem->price;
                    $total = $price * $quantity;

                    $items[] = [
                        'order_id' => $order->id,
                        'food_item_id' => $foodItem->id,
                        'name' => $foodItem->name,
                        'quantity' => $quantity,
                        'price' => $price,
                        'total' => $total,
                        'created_at' => $order->created_at,
                        'updated_at' => $order->updated_at,
                    ];
                }

                // Insert bulk để tối ưu tốc độ
                DB::table('order_items')->insert($items);
            });
            
        $this->command->info('Đã tạo 100 Orders (kèm Payments và Order Items) thành công!');
    }
}