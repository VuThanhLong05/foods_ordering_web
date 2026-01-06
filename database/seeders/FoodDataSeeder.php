<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FoodDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tạo 10 Danh mục mẫu
        $categories = [
            'Món Khai Vị', 'Món Chính', 'Hải Sản', 'Đồ Nướng', 'Lẩu',
            'Món Tráng Miệng', 'Đồ Uống', 'Món Chay', 'Ăn Vặt', 'Mì & Phở'
        ];

        $categoryIds = [];
        foreach ($categories as $catName) {
            $catId = DB::table('categories')->insertGetId([
                'name' => $catName,
                'slug' => Str::slug($catName),
                'description' => 'Các món ăn thuộc nhóm ' . $catName,
                'image' => 'categories/default.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $categoryIds[] = $catId;
        }

        // 2. Tạo 40 Món ăn mẫu (mỗi danh mục có 4 món)
        $foodNames = [
            'Súp cua', 'Gỏi cuốn', 'Chả giò', 'Khoai tây chiên',
            'Bò bít tết', 'Gà nướng mật ong', 'Cơm chiên hải sản', 'Sườn xào chua ngọt',
            'Tôm hùm bỏ lò', 'Cua rang me', 'Mực xào sa tế', 'Hàu nướng mỡ hành',
            'Thịt ba chỉ nướng', 'Bò nướng tảng', 'Gà nướng muối ớt', 'Xúc xích đức',
            'Lẩu Thái', 'Lẩu riêu cua', 'Lẩu nấm', 'Lẩu cá kèo',
            'Chè bưởi', 'Bánh flan', 'Kem vani', 'Trái cây dầm',
            'Trà đào cam sả', 'Nước ép cam', 'Cà phê sữa đá', 'Soda chanh',
            'Đậu phụ lướt ván', 'Nấm rơm kho tho', 'Canh chua chay', 'Rau củ luộc',
            'Bánh tráng trộn', 'Cá viên chiên', 'Ốc luộc', 'Chân gà sả tắc',
            'Mì xào bò', 'Phở bò tái lăn', 'Bún chả', 'Hủ tiếu Nam Vang'
        ];

        foreach ($foodNames as $index => $name) {
            // Chia đều 40 món vào 10 danh mục
            $catId = $categoryIds[floor($index / 4)];

            DB::table('food_items')->insert([
                'category_id' => $catId,
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => 'Hương vị thơm ngon khó cưỡng của món ' . $name,
                'image_path' => 'foods/sample-food.jpg',
                'price' => rand(30000, 500000), // Giá ngẫu nhiên từ 30k đến 500k
                'pre_time' => rand(15, 45),     // Thời gian chuẩn bị 15-45 phút
                'is_featured' => rand(0, 1),
                'status' => 1,
                'is_deleted' => 0,
                'rating' => rand(3, 5),
                'review_count' => rand(1, 100),
                'sold_count' => rand(10, 500),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
