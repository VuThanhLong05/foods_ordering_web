<?php

    // database/factories/OrderItemFactory.php

    namespace Database\Factories;

    use App\Models\OrderItem;
    use App\Models\Order;
    use App\Models\FoodItem;
    use Illuminate\Database\Eloquent\Factories\Factory;

    class OrderItemFactory extends Factory
    {
        /**
         * Tên Model tương ứng với Factory.
         */
        protected $model = OrderItem::class;

        /**
         * Định nghĩa các giá trị mặc định cho Model.
         */
        public function definition(): array
        {
            // 1. Lấy một món ăn ngẫu nhiên đã tồn tại
            // Đảm bảo FoodItem::count() > 0 trước khi chạy Seeder
            $foodItem = FoodItem::inRandomOrder()->first() ?? FoodItem::factory()->create();

            // 2. Định nghĩa số lượng và giá
            $quantity = $this->faker->numberBetween(1, 4);
            $price = $foodItem->price; // Lấy giá từ bản ghi FoodItem

            // 3. Tính toán tổng tiền
            $total = $price * $quantity;

            return [
                // Khóa ngoại: Tham chiếu ngẫu nhiên đến một Order đã tồn tại
                // Nếu Order::count() = 0, nó sẽ tự động tạo một Order mới.
                'order_id' => Order::factory(),

                // Khóa ngoại: ID của món ăn
                'food_item_id' => $foodItem->id,

                // Tên của món ăn (Lưu trữ tên tại thời điểm đặt hàng)
                'name' => $foodItem->name,

                'quantity' => $quantity,

                'price' => $price, // Giá của món ăn tại thời điểm đặt

                'total' => $total, // Tổng tiền cho chi tiết đơn hàng này
            ];
        }
    }
