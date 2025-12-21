@extends('layouts.layout_client')

@section('title', 'Giỏ hàng - FoodHub')

<link rel="stylesheet" href="{{ asset('assets/css/client/cart/cart.css') }}">

@section('content')
<div class="cart-page">
    <div class="container">

        <div class="cart-header">
            <div class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h1 class="cart-title">Giỏ hàng của tôi</h1>
        </div>

        <div class="cart-container">

            <div class="cart-items">
                @forelse ($items as $item)
                <div class="cart-item"
                    data-item-id="{{ $item->id }}"
                    data-unit-price="{{ $item->price }}">

                    <div class="cart-item-image">
                        <img src="{{ asset('storage/' . $item->foodItem->image_path) }}"
                            alt="{{ $item->foodItem->name }}">
                    </div>

                    <div class="cart-item-details">
                        <h3 class="cart-item-name">{{ $item->foodItem->name }}</h3>

                        @if($item->foodItem->description)
                        <p class="cart-item-description">
                            {{ $item->foodItem->description }}
                        </p>
                        @endif

                        <div class="cart-item-actions">
                            <div class="cart-item-links">
                                <span class="cart-item-link edit-item">Chỉnh sửa</span>
                                <form action="{{ route('client.cart.delete', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="cart-item-link" style="background:none;border:none;color:red;">
                                        Xóa
                                    </button>
                                </form>
                            </div>

                            <div class="quantity-control">

                                {{-- <form action="{{ route('client.cart.update', $item->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PUT') --}}
                                    {{-- <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}" data-item-id="{{ $item->id }}"> --}}
                                    <button class="quantity-btn" id="minus-btn" data-item-id="{{ $item->id }}">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                {{-- </form> --}}

                                <span class="quantity-value">{{ $item->quantity }}</span>

                                {{-- <form action="{{ route('client.cart.update', $item->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PUT') --}}
                                    {{-- <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}" data-item-id="{{ $item->id }}"> --}}
                                    <button class="quantity-btn" id="plus-btn" data-item-id="{{ $item->id }}">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                {{-- </form> --}}

                                <span class="cart-item-price"  style="min-width:100px;" >
                                    {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                    <span class="currency">đ</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-center mt-3">Giỏ hàng của bạn đang trống.</p>
                @endforelse

                @if($items->isNotEmpty())
                <div class="cart-item-links mt-3">
                    <form action="{{ route('client.cart.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn" style="background-color:#ff6b35;color:white">
                            Xóa toàn bộ giỏ hàng
                        </button>
                    </form>
                </div>
                @endif

            </div>

            <div class="cart-summary">

                <h2 class="cart-count">{{ $items->count() }} MÓN</h2>

                <!-- <div class="promo-section">
                    <label class="promo-label">Bạn có Mã giảm giá?</label>
                    <div class="promo-input-wrapper">
                        <input type="text" id="promoCode" class="promo-input" placeholder="Mã giảm giá *">
                        <button class="promo-btn" id="applyPromo">Áp dụng</button>
                    </div>
                </div> -->

                @php
                $subtotal = $items->sum(fn($i) => $i->price * $i->quantity);
                @endphp

                <!-- Summary Details -->
                <div class="summary-details">
                    <div class="summary-row">
                        <span class="summary-label">Tổng đơn hàng</span>
                        <span class="summary-value" id="subtotalAmount">
                            {{ number_format($subtotal, 0, ',', '.') }} VNĐ
                        </span>
                    </div>

                    <div class="summary-row summary-total">
                        <span class="summary-label">Tổng thanh toán</span>
                        <span class="summary-value" id="totalAmount">
                            {{ number_format($subtotal, 0, ',', '.') }} VNĐ
                        </span>
                    </div>
                </div>
                <a href="{{ route('client.checkout.index') }}" class="checkout-btn btn" id="checkoutBtn" style="border-radius: 18px; color: white;">
                    Thanh toán {{ number_format($subtotal, 0, ',', '.') }}đ
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

<!-- <script>
    // Cấu hình API
    const updateUrl = "{{ route('client.cart.update', ':id') }}";
    const deleteUrl = "{{ route('client.cart.delete', ':id') }}";
</script> -->
{{-- @push('scripts')
<script src="{{ asset('assets/js/client/cart/cart.js') }}"></script>
@endpush --}}
