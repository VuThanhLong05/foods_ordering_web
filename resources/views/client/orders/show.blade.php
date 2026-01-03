@extends('layouts.layout_client')

@section('title', 'Chi tiết đơn hàng')

<link rel="stylesheet" href="{{ asset('assets/css/client/order/show.css') }}">
@section('page', 'order-show')
@section('content')
<div class="container position-relative py-4" data-order-id="{{ $order->id }}" data-page="order-show">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <a href="{{ route('client.order.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại
                    </a>
                    <h3 class="fw-bold mb-0">Chi tiết đơn hàng: #{{ $order->code_order }}</h3>
                </div>
                <div data-order-actions-header>
                    @if ($order->status == 'finished')
                        @if(!$order->review)
                        <button type="button" class="btn btn-sm review-popup-btn" id="review-popup-btn">Đánh giá</button>
                        @endif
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
                        class="d-inline"
                        onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng?')">
                        @csrf
                        @method('PUT')
                        <button class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-x-circle me-1"></i>Hủy đơn
                        </button>
                    </form>

                    @endif
                    @if ($order->payment->status === 0 && $order->status != 'canceled')
                    <a href="{{ route('client.payment.vnpay', $order->id) }}"
                        class="btn btn-outline-info  btn-sm">
                        <i class="bi bi-credit-card me-1"></i>Thanh toán
                    </a>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body p-3">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <small class="text-muted d-block mb-1">Ngày đặt</small>
                            <strong>{{ $order->created_at->format('d/m/Y H:i') }}</strong>
                        </div>
                        <div class="col-md-3" data-order-status-container>
                            <small class="text-muted d-block mb-1">Trạng thái đơn hàng</small>
                            @php
                            $statusMap = [
                            'pending' => ['text' => 'Đang chờ', 'class' => 'bg-warning'],
                            'confirmed' => ['text' => 'Xác nhận', 'class' => 'bg-primary'],
                            'finished' => ['text' => 'Hoàn thành', 'class' => 'bg-success'],
                            'canceled' => ['text' => 'Đã hủy', 'class' => 'bg-danger'],
                            ];
                            $statusInfo = $statusMap[$order->status] ?? ['text' => $order->status, 'class' => 'bg-secondary'];
                            @endphp
                            <span class="badge px-3 py-2 {{ $statusInfo['class'] }}">
                                {{ $statusInfo['text'] }}
                            </span>
                        </div>
                        <div class="col-md-3" data-payment-status-container>
                            <small class="text-muted d-block mb-1">Trạng thái thanh toán</small>
                            @if($order->payment && $order->payment->status == 1)
                            <span class="badge bg-success px-3 py-2">Đã thanh toán</span>
                            @else
                            <span class="badge bg-warning px-3 py-2 ">Chưa thanh toán</span>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block mb-1">Phương thức</small>
                            <div class="payment-status-cell">
                                @switch($order->payment->method)
                                @case('cash')
                                <span class="badge bg-success-subtle text-success px-3 py-2">
                                    <i class="bi bi-cash-coin me-1"></i>Tiền mặt
                                </span>
                                @break
                                @case('momo')
                                <img src="https://kiwaco.vn/Uploads/thanh-toan-tien-nuoc-qua-kenh-thanh-toan-momo.png"
                                    style="max-width:90px; height:auto;"
                                    alt="MoMo">
                                @break
                                @case('vnpay')
                                <img src="https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png"
                                    style="max-width:90px; height:auto;"
                                    alt="VNPAY">
                                @break
                                @endswitch
                            </div>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block mb-1">Ghi chú</small>
                            <strong>{{ $order->note ?? 'Không có' }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-3 py-3 fw-semibold">Sản phẩm</th>
                                    <th class="px-3 py-3 fw-semibold text-end">Đơn giá</th>
                                    <th class="px-3 py-3 fw-semibold text-center">Số lượng</th>
                                    <th class="px-3 py-3 fw-semibold text-end">Tổng</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItem as $detail)
                                <tr>
                                    <td class="px-3 py-3">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('storage/' . $detail->foodItem->image_path) }}"
                                                alt="{{ $detail->foodItem->name }}"
                                                class="rounded me-3"
                                                style="width: 60px; height: 60px; object-fit: cover;">
                                            <div>
                                                <div class="fw-semibold">{{ $detail->foodItem->name }}</div>
                                                @if($detail->variant)
                                                <small class="text-muted">({{ $detail->variant }})</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-end">
                                        <span class="text-danger fw-semibold">{{ number_format($detail->price, 0, ',', '.') }}đ</span>
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        <span>{{ $detail->quantity }}</span>
                                    </td>
                                    <td class="px-3 py-3 text-end">
                                        <span class="text-danger fw-semibold">{{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}đ</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-3">
                    <div class="row justify-content-between align-content-center">
                        @if($order->review)
                            <div class="col-md-6 d-flex flex-column ">
                                <span class="label  mb-3" style="color: var(--secondary);">😍 Cảm ơn góp ý của bạn! 😍</span>
                                <div class="d-flex justify-content-around">
                                    @php
                                        $rating =$order->review->rating ?? 0;
                                    @endphp
                                    <x-five-star-rating :rating="$rating"/>
                                    <span x-data = "{rating: {{ $rating }}}" 
                                        :class="{
                                            'text-danger':  rating<=2 ,
                                            'text-success': rating >2 && rating <=3,
                                            'rating-excellent': rating >3 && rating <=5,
                                        }"
                                        x-text =" 
                                                rating < 2 ? 'Tệ' :
                                                rating < 3 ? 'Không hài lòng' :
                                                rating < 4 ? 'Bình thường' :
                                                rating < 5 ? 'Hài lòng' :
                                                'Tuyệt vời'
                                            "
                                        class=" align-self-end"
                                    ></span>
                                </div>
                                <div class="mb-2 py-2 border-bottom"></div>
                                <span class="label " style="color: var(--primary);">Theo dõi fanpage để cập nhật những tin tức mới nhất nhé! 😄</span>
                            </div>
                        @else
                            <div class="col-md-6 d-flex flex-column justify-content-center ">
                                <span class="label " style="color: var(--primary);">Theo dõi fanpage để cập nhật những tin tức mới nhất nhé! 😄</span>
                            </div>
                        @endif
                        <div class="col-md-6 ">
                            <div class="d-flex justify-content-between mb-2 py-2 border-bottom">
                                <span>Khuyến mãi</span>
                                <span class="text-danger fw-semibold">-{{ number_format($order->discount ?? 0, 0, ',', '.') }}đ</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2">
                                <span class="fs-5 fw-bold">Tổng tiền</span>
                                <span class="fs-4 text-danger fw-bold">{{ number_format($order->total, 0, ',', '.') }}đ</span>
                            </div>
                        </div>     
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="review-popup"  style="display: none;">
        <x-star-rating :order_id="$order->id"/>
    </div>   
</div>
@endsection
