<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $promotions = [
            // Giảm theo phần trăm (%)
            ['name' => 'Chào mừng bạn mới', 'code' => 'HELLOFOOD', 'type' => 'percent', 'value' => 20, 'max_discount' => 50000, 'min_order' => 100000],
            ['name' => 'Siêu tiệc cuối tuần', 'code' => 'WEEKEND50', 'type' => 'percent', 'value' => 50, 'max_discount' => 100000, 'min_order' => 200000],
            ['name' => 'Giờ vàng ưu đãi', 'code' => 'HAPPYHOUR', 'type' => 'percent', 'value' => 15, 'max_discount' => 30000, 'min_order' => 50000],
            ['name' => 'Đại tiệc sinh nhật', 'code' => 'HBDFOOD', 'type' => 'percent', 'value' => 30, 'max_discount' => 200000, 'min_order' => 500000],
            ['name' => 'Ăn ngon giá hời', 'code' => 'NGONRE', 'type' => 'percent', 'value' => 10, 'max_discount' => 20000, 'min_order' => 0],
            ['name' => 'Ưu đãi thẻ ngân hàng', 'code' => 'BANKCARD', 'type' => 'percent', 'value' => 25, 'max_discount' => 150000, 'min_order' => 300000],
            ['name' => 'Khuyến mãi mùa hè', 'code' => 'SUMMERVIBE', 'type' => 'percent', 'value' => 12, 'max_discount' => 40000, 'min_order' => 150000],

            // Giảm theo số tiền cố định (Fixed)
            ['name' => 'Giảm thẳng 20k', 'code' => 'GIAM20K', 'type' => 'fixed', 'value' => 20000, 'max_discount' => null, 'min_order' => 100000],
            ['name' => 'Tặng 50k đơn đầu', 'code' => 'FIRST50K', 'type' => 'fixed', 'value' => 50000, 'max_discount' => null, 'min_order' => 150000],
            ['name' => 'Tri ân khách hàng thân thiết', 'code' => 'LOVAL100', 'type' => 'fixed', 'value' => 100000, 'max_discount' => null, 'min_order' => 1000000],
            ['name' => 'Sáng nay ăn gì', 'code' => 'BREKKIE', 'type' => 'fixed', 'value' => 15000, 'max_discount' => null, 'min_order' => 60000],
            ['name' => 'Tiệc tối linh đình', 'code' => 'DINNERDONE', 'type' => 'fixed', 'value' => 70000, 'max_discount' => null, 'min_order' => 400000],
            ['name' => 'Freeship tối đa 25k', 'code' => 'SHIPRE', 'type' => 'fixed', 'value' => 25000, 'max_discount' => null, 'min_order' => 120000],
            ['name' => 'Mã giảm giá nội bộ', 'code' => 'INTERNALONLY', 'type' => 'fixed', 'value' => 30000, 'max_discount' => null, 'min_order' => 200000],
            ['name' => 'Thử món mới', 'code' => 'TRYNEW', 'type' => 'fixed', 'value' => 45000, 'max_discount' => null, 'min_order' => 250000],
        ];

        foreach ($promotions as $promo) {
            DB::table('promotions')->insert([
                'name' => $promo['name'],
                'code' => $promo['code'],
                'description' => 'Mã khuyến mãi ' . $promo['name'] . ' dành cho đơn hàng từ ' . number_format($promo['min_order']) . 'đ',
                'type' => $promo['type'],
                'value' => $promo['value'],
                'max_discount_amount' => $promo['max_discount'], // Cột này khớp với ảnh structure của bạn
                'min_order_amount' => $promo['min_order'],      // Cột này khớp với ảnh structure của bạn
                'usage_limit' => rand(50, 200),
                'usage_limit_per_user' => 1,
                'used_count' => 0,
                'starts_at' => Carbon::now()->subDays(5), // Bắt đầu từ 5 ngày trước
                'ends_at' => Carbon::now()->addDays(30),  // Kết thúc sau 30 ngày
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
