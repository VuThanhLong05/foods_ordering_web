<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        /* =========================
         | 1. TỔNG QUAN
         ========================= */

        // Tổng số đơn
        $totalOrders = Order::count();

        // Tổng doanh thu (chỉ đơn hoàn tất)
        $totalRevenue = Order::where('status', 'finished')->sum('total');

        // Đơn hôm nay
        $todayOrders = Order::whereDate('placed_at', today())->count();

        // Doanh thu hôm nay
        $todayRevenue = Order::where('status', 'finished')
            ->whereDate('placed_at', today())
            ->sum('total');

        // Giá trị đơn hàng trung bình
        $avgOrderValue = Order::where('status', 'finished')->avg('total');

        /* =========================
         | 2. THỐNG KÊ ĐƠN HÀNG
         ========================= */

        // Số đơn theo trạng thái
        $ordersByStatus = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // Số đơn 7 ngày gần nhất
        $ordersLast7Days = Order::select(
                DB::raw('DATE(placed_at) as date'),
                DB::raw('COUNT(*) as total')
            )
            ->where('placed_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        /* =========================
         | 3. DOANH THU
         ========================= */

        // Doanh thu 7 ngày gần nhất
        $revenueLast7Days = Order::select(
                DB::raw('DATE(placed_at) as date'),
                DB::raw('SUM(total) as revenue')
            )
            ->where('status', 'finished')
            ->where('placed_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Doanh thu theo tháng (12 tháng)
        $revenueByMonth = Order::select(
                DB::raw('YEAR(placed_at) as year'),
                DB::raw('MONTH(placed_at) as month'),
                DB::raw('SUM(total) as revenue')
            )
            ->where('status', 'finished')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        /* =========================
         | 4. KHÁCH HÀNG
         ========================= */

        // Phân biệt user & khách vãng lai
        $customerTypeStats = Order::select(
                DB::raw("
                    CASE
                        WHEN user_id IS NOT NULL THEN 'user'
                        ELSE 'guest'
                    END as customer_type
                "),
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total) as revenue')
            )
            ->where('status', 'finished')
            ->groupBy('customer_type')
            ->get();

        // dd() để debug nếu cần
        // dd(compact(
        //     'totalOrders',
        //     'totalRevenue',
        //     'todayOrders',
        //     'todayRevenue',
        //     'avgOrderValue',
        //     'ordersByStatus',
        //     'ordersLast7Days',
        //     'revenueLast7Days',
        //     'revenueByMonth',
        //     'customerTypeStats'
        // ));

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalRevenue',
            'todayOrders',
            'todayRevenue',
            'avgOrderValue',
            'ordersByStatus',
            'ordersLast7Days',
            'revenueLast7Days',
            'revenueByMonth',
            'customerTypeStats'
        ));
    }
}
