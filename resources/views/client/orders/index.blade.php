@extends('layouts.layout_client')

@section('title', 'Lịch sử đặt hàng')

<link rel="stylesheet" href="{{ asset('assets/css/client/order/order.css') }}">

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold">
            <i class="bi bi-clock-history me-2"></i>Lịch sử đặt hàng
        </h4>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th scope="col" class="py-3">Mã Đơn hàng</th>
                            <th scope="col" class="py-3">Thời gian đặt</th>
                            <th scope="col" class="py-3">Giá trị đơn hàng</th>
                            <th scope="col" class="py-3">TT đơn hàng</th>
                            <th scope="col" class="py-3">PT Thanh toán</th>
                            <th scope="col" class="py-3">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                        <tr class="align-middle text-center" data-order-id="{{ $order->id }}">
                            <th scope="row" class="fw-bold text-primary"><a href="{{route('client.order.show', $order->id)}}">#{{ $order->code_order }}</a></th>
                            <td>
                                <div>{{ date('d/m/Y', strtotime($order->placed_at)) }}</div>
                                <small class="text-muted">{{ date('H:i', strtotime($order->placed_at)) }}</small>
                            </td>
                            <td class="text-center fw-bold">{{ number_format($order->total, 0, ',', '.') }} VNĐ</td>
                            <td class="text-center order-status">
                                @switch ($order->status)
                                @case('pending')
                                <span class="badge bg-warning px-3 py-2">
                                    <i class="bi bi-clock-fill me-1"></i>Đang chờ
                                </span>
                                @break
                                @case('confirmed')
                                <span class="badge bg-primary px-3 py-2">
                                    <i class="bi bi-check-circle-fill me-1"></i>Xác nhận
                                </span>
                                @break
                                @case('finished')
                                <span class="badge bg-success px-3 py-2">
                                    <i class="bi bi-check-circle-fill me-1"></i>Hoàn thành
                                </span>
                                @break
                                @case('canceled')
                                <span class="badge bg-danger px-3 py-2">
                                    <i class="bi bi-x-circle-fill me-1"></i>Đã hủy
                                </span>
                                @break
                                @default
                                <span class="badge bg-secondary px-3 py-2">{{ $order->status }}</span>
                                @endswitch
                            </td>
                            <td class="payment-status-cell">
                                @if ($order->payment)
                                @switch ($order->payment->method)
                                @case('cash')
                                <span class="badge bg-success-subtle text-success px-3 py-2">
                                    <i class="bi bi-cash-coin me-1"></i>Tiền mặt
                                </span>
                                @break
                                @case('momo')
                                <div class="d-flex justify-content-center align-items-center">
                                    <img src="https://kiwaco.vn/Uploads/thanh-toan-tien-nuoc-qua-kenh-thanh-toan-momo.png"
                                        style="max-width:70px; height:auto;"
                                        alt="MoMo"
                                        class="img-fluid">
                                </div>
                                @break
                                @case('vnpay')
                                <div class="d-flex justify-content-center align-items-center">
                                    <img alt="VNPAY"
                                        src="https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png"
                                        class="img-fluid"
                                        style="max-width:80px; height:auto;">
                                </div>
                                @break
                                @endswitch
                                @else
                                <span class="badge bg-danger px-3 py-2">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i>Chưa thanh toán
                                </span>
                                @endif
                            </td>
                            <td class="text-center order-actions">
                                <a title="Chi tiết"
                                    href="{{ route('client.order.show', $order->id) }}"
                                    class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye me-1"></i>Chi tiết
                                </a>

                                @if ($order->status == 'finished' || $order->status == 'canceled')
                                <form action="{{ route('client.order.reorder', $order->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-outline-success btn-sm" title="Đặt lại">
                                        <i class="bi bi-repeat me-1"></i> Đặt lại
                                    </button>
                                </form>
                                @endif

                                @if($order->status === 'pending')
                                <form action="{{ route('client.order.cancel', $order->id) }}"
                                    method="POST"
                                    class="d-inline ajax-action-form"
                                    data-confirm-message="Bạn chắc chắn muốn hủy đơn hàng?">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-outline-danger btn-sm" title="Hủy" onclick="return confirm('Bạn chắc chắn muốn hủy đơn hàng')">
                                        <i class="bi bi-x-circle me-1"></i>Hủy
                                    </button>
                                </form>
                                @endif

                                @if ($order->payment && $order->payment->status === 0 && $order->status != 'canceled' && $order->status != 'finished')
                                <a title="Thanh toán"
                                    href="{{ route('client.payment.vnpay', $order->id) }}"
                                    class="btn btn-outline-info btn-sm">
                                    <i class="bi bi-cash me-1"></i>Thanh toán
                                </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($orders->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <h5 class="mt-3 text-muted">Chưa có đơn hàng nào</h5>
                <p class="text-secondary">Bạn chưa thực hiện đơn hàng nào.</p>
            </div>
            @endif
        </div>
    </div>

    @if($orders->isNotEmpty())
    <div class="mt-4 d-flex justify-content-center">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
