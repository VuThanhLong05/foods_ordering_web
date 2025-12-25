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
        'processing': 'Đang xử lý',
        'confirmed': 'Xác nhận',
        'finished': 'Hoàn thành',
        'canceled': 'Đã hủy'
    };

    const statusColors = {
        'pending': '#ffc107',
        'processing': '#17a2b8',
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
                backgroundColor: ['#667eea', '#94a3b8'],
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
                backgroundColor: ['#667eea', '#94a3b8'],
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
