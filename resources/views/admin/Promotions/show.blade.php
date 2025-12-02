@extends('layouts.layout_admin')

@section('title', 'Chi tiết khuyến mãi')

@section('content')
<h2 class="mb-3">Chi tiết khuyến mãi</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="row">
            <div class="col-md-6">
                <h5>Thông tin cơ bản</h5>
                <table class="table table-borderless">
                    <tr>
                        <th width="150">Tên khuyến mãi:</th>
                        <td>{{ $promotion->name }}</td>
                    </tr>
                    <tr>
                        <th>Mã khuyến mãi:</th>
                        <td><code>{{ $promotion->code }}</code></td>
                    </tr>
                    <tr>
                        <th>Loại:</th>
                        <td>
                            @if($promotion->type === 'percent')
                            <span class="badge bg-primary">Giảm theo phần trăm</span>
                            @else
                            <span class="badge bg-success">Giảm theo số tiền</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Giá trị:</th>
                        <td>
                            @if($promotion->type === 'percent')
                            <strong class="text-primary">{{ $promotion->value }}%</strong>
                            @else
                            <strong class="text-success">{{ number_format($promotion->value, 0, ',', '.') }}đ</strong>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Giảm tối đa:</th>
                        <td>
                            @if($promotion->max_discount_amount)
                            {{ number_format($promotion->max_discount_amount, 0, ',', '.') }}đ
                            @else
                            Không giới hạn
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Trạng thái:</th>
                        <td>
                            @if($promotion->active)
                            <span class="badge bg-success">Đang hoạt động</span>
                            @else
                            <span class="badge bg-secondary">Không hoạt động</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>

            <div class="col-md-6">
                <h5>Điều kiện & Giới hạn</h5>
                <table class="table table-borderless">
                    <tr>
                        <th width="150">Điều kiện:</th>
                        <td>
                            @if($promotion->min_order_amount)
                            {{ number_format($promotion->min_order_amount, 0, ',', '.') }}đ
                            @else
                            Không yêu cầu
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Giới hạn sử dụng:</th>
                        <td>
                            @if($promotion->usage_limit)
                            {{ number_format($promotion->usage_limit, 0, ',', '.') }} lần
                            @else
                            Không giới hạn
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Giới hạn/người:</th>
                        <td>
                            @if($promotion->usage_limit_per_user)
                            {{ number_format($promotion->usage_limit_per_user, 0, ',', '.') }} lần
                            @else
                            Không giới hạn
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Đã sử dụng:</th>
                        <td>{{ number_format($promotion->used_count, 0, ',', '.') }} lần</td>
                    </tr>
                    <tr>
                        <th>Ngày bắt đầu:</th>
                        <td>{{ $promotion->starts_at ? $promotion->starts_at->format('d/m/Y') : 'Không giới hạn' }}</td>
                    </tr>
                    <tr>
                        <th>Ngày kết thúc:</th>
                        <td>{{ $promotion->ends_at ? $promotion->ends_at->format('d/m/Y') : 'Không giới hạn' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        @if($promotion->description)
        <div class="mt-4">
            <h5>Mô tả</h5>
            <p class="text-muted">{{ $promotion->description }}</p>
        </div>
        @endif

        <!-- <div class="mt-4">
            <h5>Thời gian tạo & cập nhật</h5>
            <small class="text-muted">
                Tạo: {{ $promotion->created_at->format('d/m/Y H:i:s') }} |
                Cập nhật: {{ $promotion->updated_at->format('d/m/Y H:i:s') }}
            </small>
        </div> -->

    </div>
</div>

<div class="mt-3">
    <a href="{{ route('admin.promotion.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
    <a href="{{ route('admin.promotion.edit', $promotion->id) }}" class="btn btn-warning">
        <i class="bi bi-pencil-square"></i> Chỉnh sửa
    </a>
</div>

@endsection
