@extends('layouts.layout_admin')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Header với Bộ lọc -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-center p-3">
            <h4 class="mb-3 mb-md-0 text-primary fw-bold">
                <i class="fas fa-chart-line me-2"></i>Dashboard
            </h4>

            <div class="filter-box">
                <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex flex-wrap align-items-center gap-2">
                    <div class="input-group input-group-sm" style="width: auto;">
                        <span class="input-group-text bg-light border-end-0 text-muted ps-3 rounded-start-pill">
                            <small>Từ</small>
                        </span>
                        <input type="date" name="from_date" class="form-control border-start-0 ps-1 rounded-end-pill"
                               value="{{ $fromDate ?? '' }}">
                    </div>

                    <span class="text-muted opacity-50"><i class="fas fa-arrow-right fa-xs"></i></span>

                    <div class="input-group input-group-sm" style="width: auto;">
                        <span class="input-group-text bg-light border-end-0 text-muted ps-3 rounded-start-pill">
                            <small>Đến</small>
                        </span>
                        <input type="date" name="to_date" class="form-control border-start-0 ps-1 rounded-end-pill"
                               value="{{ $toDate ?? '' }}">
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 ms-1 shadow-sm">
                        <i class="fas fa-filter me-1"></i> Lọc
                    </button>

                    @if(request('from_date') && request('to_date'))
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm rounded-pill px-3 border shadow-sm text-secondary">
                        <i class="fas fa-sync-alt me-1"></i> Đặt lại
                    </a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <!-- Hiển thị khoảng thời gian -->
    <!-- <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="fas fa-calendar-alt me-2"></i>
        <strong>Khoảng thời gian:</strong>
        {{ date('d/m/Y', strtotime($fromDate)) }} - {{ date('d/m/Y', strtotime($toDate)) }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div> -->

    <!-- Thẻ thống kê tổng quan -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 card-hover">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Tổng đơn hàng</h6>
                            <h3 class="mb-0 fw-bold text-dark">{{ number_format($totalOrders) }}</h3>
                        </div>
                        <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                    </div>
                    <small class="text-muted mt-2 d-block">Trong khoảng thời gian chọn</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 card-hover">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Doanh thu</h6>
                            <h3 class="mb-0 fw-bold text-success">{{ number_format($totalRevenue) }}đ</h3>
                        </div>
                        <div class="icon-shape bg-success bg-opacity-10 text-success rounded-3 p-3">
                            <i class="fas fa-dollar-sign fa-lg"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                    </div>
                    <small class="text-muted mt-2 d-block">Đơn hoàn thành</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 card-hover">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Giá trị TB/Đơn</h6>
                            <h3 class="mb-0 fw-bold text-warning">{{ number_format($avgOrderValue) }}đ</h3>
                        </div>
                        <div class="icon-shape bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                            <i class="fas fa-chart-bar fa-lg"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 100%"></div>
                    </div>
                    <small class="text-muted mt-2 d-block">Giá trị trung bình trên mỗi đơn</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 card-hover">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.75rem;">Tỷ lệ hủy</h6>
                            <h3 class="mb-0 fw-bold text-danger">{{ $cancelRate }}%</h3>
                        </div>
                        <div class="icon-shape bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                            <i class="fas fa-times-circle fa-lg"></i>
                        </div>
                    </div>
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ min($cancelRate, 100) }}%"></div>
                    </div>
                    <small class="text-muted mt-2 d-block">{{ number_format($canceledOrders) }}/{{ number_format($totalOrders) }} đơn bị hủy</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Thống kê hôm nay -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="text-muted text-uppercase fw-bold small mb-0">
                        Thống kê hôm nay
                    </h6>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center py-4">
                    <div class="row w-100">
                        <div class="col-6 border-end d-flex flex-column align-items-center justify-content-center">
                            <div class="icon-circle bg-primary bg-opacity-10 text-primary mb-3 p-3 rounded-circle">
                                <i class="fas fa-shopping-bag fa-2x"></i>
                            </div>
                            <h3 class="fw-bold text-dark mb-1">{{ number_format($todayOrders) }}</h3>
                            <small class="text-muted">Đơn hàng mới</small>
                        </div>

                        <div class="col-6 d-flex flex-column align-items-center justify-content-center">
                            <div class="icon-circle bg-success bg-opacity-10 text-success mb-3 p-3 rounded-circle">
                                <i class="fas fa-money-bill-wave fa-2x"></i>
                            </div>
                            <h3 class="fw-bold text-success mb-1">{{ number_format($todayRevenue) }}đ</h3>
                            <small class="text-muted">Doanh thu</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="text-muted text-uppercase fw-bold small mb-0">
                        <i class="fas fa-chart-pie text-info me-2"></i>Tỷ lệ chuyển đổi
                    </h6>
                </div>
                <div class="card-body py-4">
                    @php
                        $percentFinished = $totalOrders > 0 ? round(($ordersByStatus['finished'] ?? 0) / $totalOrders * 100, 2) : 0;
                        $percentComfirmed = $totalOrders > 0 ? round((($ordersByStatus['confirmed'] ?? 0)) / $totalOrders * 100, 2) : 0;
                    @endphp

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <span class="fw-semibold text-dark">
                                Hoàn thành
                            </span>
                            <span class="fw-bold text-success">{{ $percentFinished }}%</span>
                        </div>
                        <div class="progress rounded-pill bg-light" style="height: 10px;">
                            <div class="progress-bar bg-success rounded-pill" role="progressbar"
                                 style="width: {{ $percentFinished }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <span class="fw-semibold text-dark">
                                Đang xử lý
                            </span>
                            <span class="fw-bold text-info">{{ $percentComfirmed }}%</span>
                        </div>
                        <div class="progress rounded-pill bg-light" style="height: 10px;">
                            <div class="progress-bar bg-info rounded-pill" role="progressbar"
                                 style="width: {{ $percentComfirmed }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ 7 ngày -->
    <div class="row g-3 mb-4">
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">
                            <i class="fas fa-calendar-week text-primary me-2"></i>Đơn hàng 7 ngày gần nhất
                        </h6>
                        <span class="badge bg-primary bg-opacity-10 text-primary">Xu hướng</span>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="orders7DaysChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">
                            <i class="fas fa-chart-line text-success me-2"></i>Doanh thu 7 ngày gần nhất
                        </h6>
                        <span class="badge bg-success bg-opacity-10 text-success">VNĐ</span>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="revenue7DaysChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ phân tích -->
    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-chart-pie text-primary me-2"></i>Trạng thái đơn hàng
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="orderStatusChart" height="180"></canvas>
                </div>
                <div class="card-footer bg-white border-0">
                    @foreach($ordersByStatus as $status => $count)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div class="d-flex align-items-center">
                            <span class="status-dot me-2" style="background: {{ ['pending' => '#ffc107', 'confirmed' => '#17a2b8', 'finished' => '#28a745', 'canceled' => '#dc3545'][$status] ?? '#999' }}"></span>
                            <span class="small">{{ ['pending' => 'Chờ xử lý', 'confirmed' => 'Xác nhận', 'finished' => 'Hoàn thành', 'canceled' => 'Đã hủy'][$status] ?? $status }}</span>
                        </div>
                        <span class="fw-bold">{{ number_format($count) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-users text-success me-2"></i>Phân loại khách hàng
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="customerTypeChart" height="180"></canvas>
                </div>
                <div class="card-footer bg-white border-0">
                    @foreach($customerTypeStats as $stat)
                    <div class="customer-stat-item mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold">
                                <i class="fas {{ $stat->customer_type === 'user' ? 'fa-user-check text-primary' : 'fa-user text-secondary' }} me-2"></i>
                                {{ $stat->customer_type === 'user' ? 'Thành viên' : 'Khách vãng lai' }}
                            </span>
                            <span class="badge bg-primary">{{ number_format($stat->total_orders) }} đơn</span>
                        </div>
                        <div class="progress mb-1" style="height: 6px;">
                            <div class="progress-bar {{ $stat->customer_type === 'user' ? 'bg-primary' : 'bg-secondary' }}"
                                 style="width: {{ $totalOrders > 0 ? round(($stat->total_orders / $totalOrders * 100), 1) : 0 }}%"></div>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-money-bill-wave me-1"></i>
                            {{ number_format($stat->revenue) }}đ
                        </small>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-chart-bar text-warning me-2"></i>So sánh doanh thu
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="revenueComparisonChart" height="180"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Doanh thu 12 tháng -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-calendar-alt text-danger me-2"></i>Doanh thu 12 tháng gần nhất
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="revenueMonthChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card-hover {
        transition: all 0.3s ease;
    }

    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
    }

    .icon-circle {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }

    .customer-stat-item:last-child {
        margin-bottom: 0 !important;
    }

    .bg-gradient-success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
    // Config mặc định
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#6c757d';

    const dashboardData = {
        totalOrders: {{ $totalOrders }},
        ordersByStatus: @json($ordersByStatus),
        ordersLast7Days: @json($ordersLast7Days),
        revenueLast7Days: @json($revenueLast7Days),
        revenueByMonth: @json($revenueByMonth),
        customerTypeStats: @json($customerTypeStats)
    };

    // Format ngày
    function formatDate(dateStr) {
        const date = new Date(dateStr);
        return date.getDate() + '/' + (date.getMonth() + 1);
    }

    // Biểu đồ đơn hàng 7 ngày
    new Chart(document.getElementById('orders7DaysChart'), {
        type: 'line',
        data: {
            labels: dashboardData.ordersLast7Days.map(d => formatDate(d.date)),
            datasets: [{
                label: 'Số đơn',
                data: dashboardData.ordersLast7Days.map(d => d.total),
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#667eea',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f0f0f0' },
                    ticks: { precision: 0 }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // Biểu đồ doanh thu 7 ngày
    new Chart(document.getElementById('revenue7DaysChart'), {
        type: 'line',
        data: {
            labels: dashboardData.revenueLast7Days.map(d => formatDate(d.date)),
            datasets: [{
                label: 'Doanh thu (triệu VNĐ)',
                data: dashboardData.revenueLast7Days.map(d => (d.revenue / 1000000).toFixed(2)),
                borderColor: '#11998e',
                backgroundColor: 'rgba(17, 153, 142, 0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#11998e',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: (context) => context.parsed.y + ' triệu VNĐ'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f0f0f0' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // Biểu đồ trạng thái
    const statusLabels = {
        'pending': 'Chờ xử lý',
        'confirmed': 'Đã xác nhận',
        'shipping': 'Đang giao',
        'finished': 'Hoàn thành',
        'canceled': 'Đã hủy'
    };

    const statusColors = {
        'pending': '#ffc107',
        'confirmed': '#17a2b8',
        'shipping': '#007bff',
        'finished': '#28a745',
        'canceled': '#dc3545'
    };

    new Chart(document.getElementById('orderStatusChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(dashboardData.ordersByStatus).map(k => statusLabels[k] || k),
            datasets: [{
                data: Object.values(dashboardData.ordersByStatus),
                backgroundColor: Object.keys(dashboardData.ordersByStatus).map(k => statusColors[k] || '#999'),
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12
                }
            }
        }
    });

    // Biểu đồ khách hàng
    const customerLabels = dashboardData.customerTypeStats.map(s =>
        s.customer_type === 'user' ? 'Thành viên' : 'Khách vãng lai'
    );
    const customerData = dashboardData.customerTypeStats.map(s => s.total_orders);

    new Chart(document.getElementById('customerTypeChart'), {
        type: 'doughnut',
        data: {
            labels: customerLabels,
            datasets: [{
                data: customerData,
                backgroundColor: ['#94a3b8', '#667eea'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12
                }
            }
        }
    });

    // So sánh doanh thu
    const revenueByType = dashboardData.customerTypeStats.map(s => (s.revenue / 1000000).toFixed(2));

    new Chart(document.getElementById('revenueComparisonChart'), {
        type: 'bar',
        data: {
            labels: customerLabels,
            datasets: [{
                label: 'Doanh thu (triệu VNĐ)',
                data: revenueByType,
                backgroundColor: ['#94a3b8', '#667eea'],
                borderRadius: 8,
                barThickness: 60
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: (context) => context.parsed.y + ' triệu VNĐ'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f0f0f0' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // Doanh thu 12 tháng
    const monthData = [...dashboardData.revenueByMonth].reverse();
    new Chart(document.getElementById('revenueMonthChart'), {
        type: 'bar',
        data: {
            labels: monthData.map(d => `T${d.month}/${d.year}`),
            datasets: [{
                label: 'Doanh thu (triệu VNĐ)',
                data: monthData.map(d => (d.revenue / 1000000).toFixed(2)),
                backgroundColor: '#667eea',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: (context) => context.parsed.y + ' triệu VNĐ'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f0f0f0' }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush
