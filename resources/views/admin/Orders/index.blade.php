@extends('layouts.layout_admin')

@section('title', 'Đơn hàng')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Danh sách đơn hàng</h2>

        
    </div>


    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">STT</th>
                        <th scope="col" class="text-center">Mã Đơn hàng</th>
                        <th scope="col" class="text-center">Tên Khách hàng</th>
                        <th scope="col" class="text-center" >Tổng tiền</th>
                        <th scope="col" class="text-center">Phương thức</th>
                        <th scope="col" class="text-center">Trạng thái</th>
                        <th scope="col" class="text-center">Ngày đặt</th>
                        <th scope="col" class="text-center" style="width: 130px">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orderItems as $orderItem)

                        <tr class="align-middle">
                            {{-- Số thứ tự, sử dụng phương thức firstItem() của Laravel Paginator --}}
                            <th scope="row">#{{$orderItems->firstItem() + $loop->index }}</th>

                            <td class="text-center">{{ $orderItem->id }}</td>
                            <td class="text-center">{{ $orderItem->customer->name }}</td>
                            <td class="text-center" >{{ number_format($orderItem->total, 0, ',', '.') }} VND</td>
                            <td class="text-center " >
                            @if ($orderItem->payment)
                                @switch ($orderItem->payment->method)
                                    @case('cash')
                                        <span class="text-success " ><p class=" mt-1 mb-1">Tiền mặt</p></span>
                                        @break
                                    @case('momo')
                                        <img src="https://kiwaco.vn/Uploads/thanh-toan-tien-nuoc-qua-kenh-thanh-toan-momo.png" style="width:80px;color:transparent" alt="MoMo">
                                        @break
                                    @case('vnpay')
                                        <img alt="Cổng thanh toán VNPAY" 
                                            sizes="100vw" 
                                            srcset="https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png 640w, https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png 750w, https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png 828w, https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png 1080w, https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png 1200w, https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png 1920w, https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png 2048w, https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png 3840w" src="https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png" decoding="async" data-nimg="fill" class="brand-item_logo" loading="lazy" style="width:100px;color:transparent">
                                        @break
                                @endswitch
                            @else
                                <span class="badge bg-danger" ><p class=" mt-1 mb-1 " style="margin:0 14px 0 14px" >Chưa thanh toán</p></span>
                            @endif
                            </td>
                            <td class="text-center " style="height: 50px;">
                                @switch ($orderItem->status)
                                    @case('pending')
                                        <span class="badge bg-warning"><p class=" mt-1 mb-1 " style="margin:0 7px 0 7px">Đang chờ</p></span>
                                        @break
                                    @case('confirmed' )
                                        <span class="badge bg-primary"><p class="ms-2 me-2 mt-1 mb-1 ">Xác nhận</p></span>
                                        @break
                                    @case('finished')
                                        <span class="badge bg-success"><p class=" mt-1 mb-1  " style="margin:0 1px 0 1px">Hoàn thành</p></span>
                                        @break
                                     @case('canceled')
                                        <span class="badge bg-danger"><p class=" mt-1 mb-1 " style="margin:0 14px 0 14px">Đã hủy</p></span>
                                        @break
                                @endswitch
                            </td>

                            <td class="text-center">{{ $orderItem->placed_at?->format('d/m/Y H:i') ?? 'Chưa xác định' }}</td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center align-items-center gap-2">

                                    <a title="Chi tiết" href="{{ route('admin.order.show', $orderItem->id) }}"
                                        class="btn btn-primary **btn-sm**"><i class="bi bi-eye"></i>
                                    </a>
                                    <a title="Chỉnh sửa" href="{{ route('admin.order.edit', $orderItem->id) }}"
                                        class="btn btn-warning **btn-sm**">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    {{-- <form action="{{ route('admin.order.destroy', $orderItem->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button title="Xóa" class="btn btn-danger **btn-sm**"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa?')">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </form> --}}
                                </div>
                            </td>
                        </tr>

                    @endforeach
                </tbody>
            </table>
            <div>
                {{ $orderItems->links() }}
            </div>
        </div>
    </div>
@endsection