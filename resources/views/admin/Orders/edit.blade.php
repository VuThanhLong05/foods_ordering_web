@extends('layouts.layout_admin')

@section('title', 'Chỉnh Sửa Đơn Hàng ')

@section('content')
    <div class="d-flex mb-1 justify-content-between">
        <h2 class="">Chỉnh Sửa Đơn Hàng #{{ $order->id }}</h2>
        <a href="{{ route('admin.order.index') }}" class="btn btn-secondary " style="height: fit-content;">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.order.update', $order->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <h3>Thông tin Khách hàng & Khuyến mãi</h3>

                        {{-- Khóa ngoại: customer_id --}}
                        <div class="mb-3">
                            <label class="form-label">Khách hàng</label>
                            <span class="form-control">
                                {{ $order->customer->name . ' - ' . $order->customer->email}}
                            </span>
                            @error('customer_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Khóa ngoại: promotion_id --}}
                        <div class="mb-3">
                            <label class="form-label">Mã khuyến mãi</label>
                            <span class="form-control">
                                {{ isset($order->promotion) ? $order->promotion->code . ' - ' . number_format($order->discount ?? 0, 0, ',', '.') . ' VND' : 'Không áp mã giảm giá'}}
                            </span>
                            @error('promotion_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Thông tin thời gian & ghi chú --}}
                        <div>
                            <div class="mb-3">
                                <label class="form-label">Thời gian lấy hàng (Pickup Time)</label>
                                {{-- Định dạng datetime-local cần định dạng lại output của timestamp --}}
                                @php
                                    $pickupTimeValue = old('pickup_time', $order->pickup_time ? \Carbon\Carbon::parse($order->pickup_time)->format('Y-m-d\TH:i') : null);
                                @endphp
                                <input type="datetime-local" name="pickup_time" class="form-control"
                                    value="{{ $pickupTimeValue }}">
                                <small class="form-text text-muted">Nếu để trống, sẽ là giao hàng/lấy hàng càng sớm càng
                                    tốt.</small>
                                @error('pickup_time')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ghi chú</label>
                                <textarea name="note" class="form-control"
                                    rows="4">{{ old('note', $order->note) }}</textarea>
                                @error('note')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h3>Thanh toán & Trạng thái</h3>

                        {{-- Trạng thái (ENUM) --}}
                        <div class="mb-3">
                            <label class="form-label">Trạng thái đơn hàng</label>
                            @php
                                $currentStatus = old('status', $order->status);
                            @endphp
                            <select name="status" id="order-status" class="form-control" required>
                                <option value="pending" {{ $currentStatus == 'pending' ? 'selected' : '' }}>Pending (Chờ xác
                                    nhận)</option>
                                <option value="confirmed" {{ $currentStatus == 'confirmed' ? 'selected' : '' }}>Confirmed (Đã
                                    xác nhận)</option>
                                <option value="finished" {{ $currentStatus == 'finished' ? 'selected' : '' }}>Finished (Hoàn
                                    thành)</option>
                                <option value="canceled" {{ $currentStatus == 'canceled' ? 'selected' : '' }}>Canceled (Đã
                                    hủy)</option>
                            </select>
                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Phương thức thanh toán (ENUM) --}}
                        <div class="mb-3 row">
                            <div class="col-6">
                                <label class="form-label">Phương thức thanh toán</label>
                                @php
                                    $currentPaymentMethod = old('payment_method', $order->payment->method);
                                @endphp

                                <select name="payment_method" class="form-control" required>

                                    <option value="cash" {{ $currentPaymentMethod == true ? 'selected' : '' }}>Tiền mặt (Cash)
                                    </option>
                                    <option value="momo" {{ $currentPaymentMethod == 'momo' ? 'selected' : '' }}>Momo</option>
                                    <option value="vnpay" {{ $currentPaymentMethod == 'vnpay' ? 'selected' : '' }}>Vnpay
                                    </option>
                                </select>
                                @error('payment_method')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label">Trạng thái thanh toán</label>
                                @php
                                    $currentPaymentStatus = old('payment_status', $order->payment->status);
                                @endphp
                                <select name="payment_status" id="payment-status" class="form-control" required>
                                    <option value="1" {{ $currentPaymentStatus == true ? 'selected' : '' }}>Đã thanh toán
                                    </option>
                                    <option value="0" {{ $currentPaymentStatus == false ? 'selected' : '' }}>Chưa thanh toán
                                    </option>
                                </select>
                                @error('payment_status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Tiền tệ --}}
                        <div class="mb-3">
                            <label class="form-label">Tổng phụ (Subtotal)</label>
                            <span type="text" class="form-control">{{ number_format($order->subtotal, 0, ',', '.') }} VND
                            </span>
                            <input type="hidden" name="subtotal" class="form-control" value="{{ $order?->subtotal ?? 0  }}">

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Giảm giá (Discount)</label>
                            <input type="hidden" name="discount" class="form-control" value="{{ $order?->discount ?? 0  }}">
                            <span class="form-control">{{ number_format($order?->discount ?? 0, 0, ',', '.') }} VND </span>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tổng cộng (Total)</label>
                            <span class="form-control">{{  number_format($order?->total ?? 0, 0, ',', '.') }} VND </span>
                            <input type="hidden" name="total" class="form-control" value="{{ $order?->total ?? 0  }}">

                        </div>
                    </div>
                </div> {{-- End row --}}
                <button type="submit" class="btn btn-primary">Cập nhật Đơn Hàng</button>
                <a href="{{ route('admin.order.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>


    <div class="card-body card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Danh sách món ăn</h2>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="text-center">
                            <th scope="col">STT</th>
                            <th scope="col">Tên món ăn</th>
                            <th scope="col">Đơn giá</th>
                            <th scope="col">Số lượng</th>
                            <th scope="col">Thành tiền</th>
                            <th scope="col" style="width: 130px">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orderItems as $orderItem)
                            @if(!$orderItem->deleted_at)
                                <tr class="align-middle text-center ">
                                    <th scope="row">#{{ $loop->iteration }}</th>
                                    <td>
                                        <strong>{{ $orderItem->name }}</strong>
                                    </td>

                                    <td>
                                        <strong>{{ $orderItem->price }}</strong>
                                    </td>

                                    <td class="align-middle text-center">
                                        @if($order->status == 'canceled' || $order->status == 'finished')
                                            <span class="d-flex justify-content-center">{{ $orderItem->quantity }} </span>
                                        @else
                                            <form class="update-item-form d-flex justify-content-center"
                                                action="{{ route('admin.order.orderItems.updateItems', $orderItem->id) }}" method="POST"
                                                data-item-id="{{ $orderItem->id }}">
                                                @csrf
                                                @method('PUT')
                                                <div class=" d-flex input-group" style="width: 150px;">
                                                    {{-- Nút giảm (dùng class 'btn-decrement') --}}
                                                    <button class="btn btn-sm-secondary btn-decrement" type="button"
                                                        data-item-id="{{ $orderItem->id }}" data-action="decrement">
                                                        <i class="bi bi-dash"></i>
                                                    </button>

                                                    {{-- Input Số lượng (dùng class 'item-quantity') --}}
                                                    <input class="form-control text-center item-quantity rounded-4" type="number"
                                                        name="food-item-quantity" min="0"
                                                        data-original-quantity="{{ $orderItem->quantity }}"
                                                        value="{{ $orderItem->quantity }}" style="max-width:50px;">

                                                    <input type="hidden" value="{{ $orderItem->food_item_id}}" name="food_item_id" />
                                                    {{-- Nút tăng (dùng class 'btn-increment') --}}
                                                    <button class="btn btn-sm-secondary btn-increment" type="button"
                                                        data-item-id="{{ $orderItem->id }}" data-action="increment">
                                                        <i class="bi bi-plus"></i>
                                                    </button>

                                                    {{-- Nút xác nhận/cập nhật (Mặc định ẩn, chỉ hiện khi số lượng thay đổi) --}}
                                                    <div class="position-relative">
                                                        <button type="submit"
                                                            class="btn btn-sm btn-success btn-confirm-update position-absolute"
                                                            title="Cập nhật số lượng" hidden style="width: 7rem; left: 20px;top:3.5px">
                                                            <i class="bi bi-check2"></i> Cập nhật
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        @endif
                                    </td>
                                    <td><strong>{{ number_format($orderItem->total, 0, ',', '.') }} VND</strong></td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <a title="Chi tiết"
                                                href="{{ route('admin.food_items.show', $orderItem->food_item_id) }}"
                                                class="btn btn-primary "><i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card shadow-sm mt-4">
            <div class="card-body ">
                <h3 class="mb-3"> Thêm Món ăn Mới</h3>

                <form action="{{ route('admin.order.orderItems.createItems', $order->id) }}" method="POST">
                    @csrf

                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label for="Category" class="form-label">Danh mục món ăn</label>
                            <div class="error-message-container " style="min-height: 20px">
                                @error('Category')
                                    <span class="custom-error-text text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <select id="Category" name="Category" data-original-category="" class="form-select" required>
                                <option value="">-- Chọn danh mục --</option>
                                @foreach ($categories as $Category)
                                    <option value="{{ $Category->id }}">
                                        {{ $Category->name }}
                                    </option>
                                @endforeach
                            </select>


                        </div>
                        <div class="col-md-3">
                            <label for="food_item_id" class="form-label">Món ăn</label>
                            <div class="error-message-container " style="min-height: 20px">
                                @error('food_item_id')
                                    <span class="custom-error-text text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <select id="food_item_id" name="food_item_id" class="form-select" disabled required>
                                <option value="">-- Vui lòng chọn danh mục trước --</option>
                            </select>

                        </div>

                        <div class="col-md-3">
                            <label for="food-item-quantity" class="form-label">Số lượng</label>
                            <div class="error-message-container " style="min-height: 20px">
                                @error('food-item-quantity')
                                    <span class="custom-error-text text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <input type="number" name="food-item-quantity" id="food-item-quantity" class="form-control"
                                disabled min="0" required>

                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-cart-plus"></i> Thêm vào đơn
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('assets/js/admin/Order/orderItemChange.js') }}"></script>
@endpush