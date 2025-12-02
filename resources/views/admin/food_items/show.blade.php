@extends('layouts.layout_admin')

@section('title', 'Chi tiết Món ăn: ' . $foodItem->name)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Chi tiết Món ăn: {{ $foodItem->name }}</h2>
        <div>
            <a href="{{ route('admin.food_items.edit', $foodItem->slug) }}" class="btn btn-warning">Sửa</a>
            <a href="{{ route('admin.food_items.index') }}" class="btn btn-secondary">Quay lại danh sách</a>
        </div>
    </div>
    <hr>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    @if ($foodItem->image_path)
                        <img src="{{ asset('storage/' . $foodItem->image_path) }}" alt="{{ $foodItem->name }}"
                            class="img-fluid rounded border mb-3" style="max-height: 500px; object-fit: cover;">
                    @else
                        <p class="text-muted">Không có hình ảnh</p>
                    @endif
                    <p class="mt-3">
                        @if ($foodItem->is_featured)
                            <span class="badge bg-primary">Nổi bật</span>
                        @endif
                    </p>
                </div>

                <div class="col-md-8">
                    <h4 class="mb-3">Thông tin chi tiết</h4>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 30%;">Tên món ăn:</th>
                            <td>{{ $foodItem->name }}</td>
                        </tr>
                        <tr>
                            <th>Danh mục:</th>

                            <td>{{ $foodItem->category->name ?? 'Không xác định' }}</td>
                        </tr>
                        <tr>
                            <th>Giá:</th>
                            <td>{{ number_format($foodItem->price, 0, ',', '.') }} VND</td>
                        </tr>
                        <tr>
                            <th>Thời gian chuẩn bị:</th>
                            <td>{{ $foodItem->prep_time }} phút</td>
                        </tr>
                        <tr>

                            <th>Trạng thái:</th>
                            <td><span class="badge {{ $foodItem->status ? 'bg-success' : 'bg-danger' }}">
                                    {{ $foodItem->status ? 'Đang hoạt động' : 'Ngừng bán' }}
                                </span></td>
                        </tr>
                        <tr>
                            <th>Ngày tạo:</th>
                            <td>{{ $foodItem->created_at?->format('d/m/Y H:i') ?? 'Chưa xác định    ' }}</td>
                        </tr>
                        <tr>
                            <th>Ngày cập nhật:</th>
                            <td>{{ $foodItem->updated_at?->format('d/m/Y H:i') ?? 'Chưa xác định    ' }}</td>
                        </tr>
                    </table>

                    <h4 class="mt-4">Mô tả</h4>
                    <div class="border p-3 bg-light rounded">
                        <p>{{ $foodItem->description ?? 'Không có mô tả chi tiết.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection