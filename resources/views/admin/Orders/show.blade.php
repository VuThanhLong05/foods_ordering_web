@extends('layouts.layout_admin')

@section('title', 'Chỉnh Sửa Đơn Hàng ')

@section('content')
    
    <div class="d-flex mb-1 justify-content-between">
        <h2 class="">Chi tiết Đơn Hàng #{{ $order->id }}</h2>
        <a href="{{ route('admin.order.index') }}" class="btn btn-secondary " style="height: fit-content;">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h3>Thông tin Khách hàng & Khuyến mãi</h3>

                        {{-- Khóa ngoại: customer_id --}}
                        <div class="mb-3">
                            <label class="form-label">Khách hàng</label>
                            <p class="form-control">
                                {{ $order->customer->name . ' - ' . $order->customer->email}}
                            </p>
                        
                        </div>

                        {{-- Khóa ngoại: promotion_id --}}
                        <div class="mb-3">
                            <label class="form-label">Mã khuyến mãi</label>
                            <p class="form-control">
                                {{ isset($order->promotion->name) ? $order->promotion->name . ' - ' . $order->promotion->code : 'Không áp mã giảm giá' }}
                            </p>
                           
                        </div>

                        {{-- Thông tin thời gian & ghi chú --}}
                        <div>
                            <div class="mb-3">
                                <label class="form-label">Thời gian lấy hàng (Pickup Time)</label>
                                {{-- Định dạng datetime-local cần định dạng lại output của timestamp --}}
                               
                                <p class="form-control">{{$order->pickup_time ? \Carbon\Carbon::parse($order->pickup_time)->format('Y-m-d\TH:i') : 'Lấy tại chỗ' }}</p>

                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ghi chú</label>
                                <textarea name="note" class="form-control"
                                    rows="4" disabled>{{ old('note', $order->note) }}</textarea>
                           
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h3>Thanh toán & Trạng thái</h3>

                        {{-- Trạng thái (ENUM) --}}
                        <div class="mb-3">
                            <label class="form-label">Trạng thái đơn hàng</label>
                           <p class="form-control">{{ $order->status }}</p>
                            
                          
                        </div>

                        {{-- Phương thức thanh toán (ENUM) --}}                      
                            
                        
                        <div class="mb-3 d-flex row">
                            <div class="col-6">
                                <label class="form-label ">Phương thức thanh toán</label>
                                @switch ($order->payment->method)
                                        @case('cash')
                                            <p class="form-control" >Tiền mặt</p>
                                            @break
                                        @case('momo')
                                            <p  class="form-control">Momo</p>
                                            @break
                                        @case('vnpay')
                                            <p  class="form-control">VNPAY</p>
                                            @break
                                    @endswitch
                            </div>
                           <div class=" col-6">
                                <label class="form-label">Trạng thái thanh toán</label>
                                    <p  class="form-control">{{ $order->payment->status }}</p>
                           </div>
                        </div>

                        {{-- Tiền tệ --}}
                        <div class="mb-3">
                            <label class="form-label">Tổng phụ (Subtotal)</label>
                            <p type="text" class="form-control">{{ number_format($order->subtotal, 0, ',', '.') }} VND </p>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Giảm giá (Discount)</label>
                            <p class="form-control">{{ number_format($order?->discount ?? 0, 0, ',', '.') }} VND </p>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tổng cộng (Total)</label>
                            <p class="form-control">{{  number_format($order?->total ?? 0, 0, ',', '.') }} VND </p>

                        </div>
                    </div>
                </div> 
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
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orderItems as $orderItem)
                            @if(!$orderItem->deleted_at)
                                <tr class="align-middle text-center">
                                    <th scope="row">#{{ $loop->iteration }}</th>
                                    <td>
                                        <strong>{{ $orderItem->name }}</strong>
                                    </td>

                                    <td>
                                        <strong>{{ $orderItem->price }}</strong>
                                    </td>

                                    <td>
                                        <div>
                                            <strong>{{ $orderItem->quantity }}</strong>
                                        </div>
                                    </td>
                                    <td><strong>{{ number_format($orderItem->total, 0, ',', '.') }} VND</strong></td>
                                 
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
{{-- @push
    <script src="{{ asset('js/admin/Order/orderItemChange.js') }}"></script>
@endpush --}}