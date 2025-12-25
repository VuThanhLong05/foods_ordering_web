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
         | 0. LỌC THỜI GIAN
         ========================= */

        $fromDate = request('from_date');
        $toDate   = request('to_date');

        // Nếu không chọn → mặc định 30 ngày
        if (!$fromDate || !$toDate) {
            $fromDate = now()->subDays(30)->toDateString();
            $toDate   = now()->toDateString();
        }

        /* =========================
         | 1. TỔNG QUAN (THEO FILTER)
         ========================= */

        // Tổng số đơn
        $totalOrders = Order::whereBetween('placed_at', [
                $fromDate . ' 00:00:00',
                $toDate . ' 23:59:59'
            ])->count();

        // Tổng doanh thu (chỉ đơn hoàn tất)
        $totalRevenue = Order::where('status', 'finished')
            ->whereBetween('placed_at', [
                $fromDate . ' 00:00:00',
                $toDate . ' 23:59:59'
            ])
            ->sum('total');

        // Giá trị đơn hàng trung bình (AOV)
        $avgOrderValue = Order::where('status', 'finished')
            ->whereBetween('placed_at', [
                $fromDate . ' 00:00:00',
                $toDate . ' 23:59:59'
            ])
            ->avg('total');

        /* =========================
         | 2. TỶ LỆ HỦY ĐƠN
         ========================= */

        // Số đơn bị hủy
        $canceledOrders = Order::where('status', 'canceled')
            ->whereBetween('placed_at', [
                $fromDate . ' 00:00:00',
                $toDate . ' 23:59:59'
            ])
            ->count();

        // Tỷ lệ hủy (%)
        $cancelRate = $totalOrders > 0
            ? round(($canceledOrders / $totalOrders) * 100, 2)
            : 0;

        /* =========================
         | 3. HIỆU SUẤT HÔM NAY
         | (KHÔNG PHỤ THUỘC FILTER)
         ========================= */

        $todayOrders = Order::whereDate('placed_at', today())->count();

        $todayRevenue = Order::where('status', 'finished')
            ->whereDate('placed_at', today())
            ->sum('total');

        /* =========================
         | 4. ĐƠN HÀNG THEO TRẠNG THÁI
         ========================= */

        $ordersByStatus = Order::whereBetween('placed_at', [
                $fromDate . ' 00:00:00',
                $toDate . ' 23:59:59'
            ])
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');
            // dd($ordersByStatus);

        /* =========================
         | 5. XU HƯỚNG 7 NGÀY
         ========================= */

        // Đơn 7 ngày gần nhất
        $ordersLast7Days = Order::select(
                DB::raw('DATE(placed_at) as date'),
                DB::raw('COUNT(*) as total')
            )
            ->where('placed_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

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

        /* =========================
         | 6. DOANH THU 12 THÁNG
         ========================= */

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
         | 7. LOẠI KHÁCH HÀNG
         ========================= */

        $customerTypeStats = Order::where('status', 'finished')
            ->whereBetween('placed_at', [
                $fromDate . ' 00:00:00',
                $toDate . ' 23:59:59'
            ])
            ->select(
                DB::raw("CASE WHEN user_id IS NOT NULL THEN 'user' ELSE 'guest' END as customer_type"),
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total) as revenue')
            )
            ->groupBy('customer_type')
            ->get();
        // dd($customerTypeStats);

        return view('admin.dashboard', compact(
            'fromDate',
            'toDate',
            'totalOrders',
            'totalRevenue',
            'avgOrderValue',
            'canceledOrders',
            'cancelRate',
            'todayOrders',
            'todayRevenue',
            'ordersByStatus',
            'ordersLast7Days',
            'revenueLast7Days',
            'revenueByMonth',
            'customerTypeStats'
        ));
    }
}
