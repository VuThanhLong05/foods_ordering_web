@extends('layouts.layout_client')

@section('title', 'Thanh toán')

@section('content')
<div class="container my-4">
    <h2 class="mb-4">Thanh toán</h2>

    <form method="POST" action="{{ route('client.checkout.store') }}">
        @csrf
        <div class="row g-4">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header fw-bold">
                        Thông tin khách hàng
                    </div>

                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Họ tên <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $customer->name ?? '') }}">
                            @error('name')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $customer->email ?? '') }}">
                            @error('email')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Số điện thoại</label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $customer->phone ?? '') }}">
                            @error('phone')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Thời gian đến lấy <span class="text-danger">*</span>
                            </label>
                            <input type="datetime-local" name="pickup_time" class="form-control @error('pickup_time') is-invalid @enderror" value="{{ old('pickup_time') }}">
                            @error('pickup_time')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ghi chú</label>
                            <textarea name="note" class="form-control @error('note') is-invalid @enderror" rows="2" placeholder="Ghi chú cho cửa hàng...">{{ old('note') }}</textarea>
                            @error('note')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-light fw-bold">
                        Đơn hàng của bạn
                    </div>

                    <div class="card-body">
                        <ul class="list-group list-group-flush mb-3">
                            @foreach ($items as $item)
                            <li class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex gap-2 align-items-center">
                                        <img
                                            src="{{ asset('storage/' . $item->foodItem->image_path) }}"
                                            style="width:42px;height:42px;border-radius:6px;object-fit:cover">
                                        <div>
                                            <div class="fw-semibold">{{ $item->foodItem->name }}</div>
                                            <small class="text-muted">x {{ $item->quantity }} phần</small>
                                        </div>
                                    </div>
                                    <div class="fw-semibold text-primary-emphasis">
                                        {{ number_format($item->price * $item->quantity, 0, ',', '.') }} VNĐ
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Mã giảm giá
                            </label>
                            <div class="d-flex gap-2">
                                <input type="text" id="promotion_code" name="promotion_code" class="form-control @error('promotion_code') is-invalid @enderror" placeholder="Nhập mã giảm giá" value="{{ old('promotion_code') }}">
                                <button type="button" class="btn w-50 btn-sm" style="background-color:#ff6b35 !important; color:white !important;" id="apply-promotion-btn" hidden >
                                    Áp dụng
                                </button>
                            </div>
                            <span class=" text-success" id="promotion-success"></span>
                            <span class=" text-danger" id="promotion-error"></span>
                            @error('promotion_code')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label class="form-label fw-semibold d-block">
                                Phương thức thanh toán
                            </label>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="payment_method" value="cash"
                                    {{ old('payment_method', 'cash') === 'cash' ? 'checked' : '' }}>
                                <label class="form-check-label">
                                    Tiền mặt
                                </label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="payment_method" value="vnpay"
                                    {{ old('payment_method') === 'vnpay' ? 'checked' : '' }}>
                                <label class="form-check-label">
                                    <img style="width: 35px;" src="data:image/png;base64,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" alt="">
                                </label>
                            </div>
                        </div>
                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold fs-10">Giảm giá</span>
                            <span class="fw-bold fs-10 text-success-emphasis" id="discount">
                               - {{ number_format($subtotal, 0, ',', '.') }} VNĐ
                            </span>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold fs-5">Tổng thanh toán</span>
                            <span class="fw-bold fs-5 text-danger" id="total">
                                {{ number_format($subtotal, 0, ',', '.') }} VNĐ
                            </span>
                        </div>

                        <button type="submit" class="btn w-100 py-2" style="background-color:#ff6b35;color:white">
                            Đặt hàng ngay
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
{{-- @push('scripts')
<script src="{{ asset('assets/js/client/checkout/checkout.js') }}"></script>
@endpush --}}