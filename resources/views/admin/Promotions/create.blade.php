@extends('layouts.layout_admin')

@section('title', 'Khuyến mãi')

@section('content')
<h2 class="mb-3">Thêm khuyến mãi</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ route('admin.promotion.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tên khuyến mãi</label>
                    <input type="text" name="name" class="form-control" value="{{old('name')}}">
                    @error('name')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Mã khuyến mãi</label>
                    <input type="text" name="code" class="form-control" value="{{old('code')}}">
                    @error('code')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Loại khuyến mãi</label>
                    <select name="type" class="form-control">
                        <option value="percent" {{ old('type') == 'percent' ? 'selected' : '' }}>Giảm theo phần trăm</option>
                        <option value="fixed" {{ old('type') == 'fixed' ? 'selected' : '' }}>Giảm theo số tiền</option>
                    </select>
                    @error('type')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Giá trị</label>
                    <input type="number" name="value" class="form-control" step="0.01" value="{{old('value')}}">
                    @error('value')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Giảm tối đa (VNĐ)</label>
                    <input type="number" name="max_discount_amount" class="form-control" value="{{old('max_discount_amount')}}">
                    @error('max_discount_amount')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Đơn hàng tối thiểu (VNĐ)</label>
                    <input type="number" name="min_order_amount" class="form-control" value="{{old('min_order_amount')}}">
                    @error('min_order_amount')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Giới hạn sử dụng</label>
                    <input type="number" name="usage_limit" class="form-control" value="{{old('usage_limit')}}">
                    @error('usage_limit')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Giới hạn/người dùng</label>
                    <input type="number" name="usage_limit_per_user" class="form-control" value="{{old('usage_limit_per_user')}}">
                    @error('usage_limit_per_user')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Ngày bắt đầu</label>
                    <input type="date" name="starts_at" class="form-control" value="{{old('starts_at')}}">
                    @error('starts_at')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Ngày kết thúc</label>
                    <input type="date" name="ends_at" class="form-control" value="{{old('ends_at')}}">
                    @error('ends_at')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" name="active" class="form-check-input" id="active" value="1" {{ old('active') ? 'checked' : '' }}>
                    <label class="form-check-label" for="active">Kích hoạt</label>
                </div>
                @error('active')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="3">{{old('description')}}</textarea>
                @error('description')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-success">Thêm mới</button>
            <a href="{{ route('admin.promotion.index') }}" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>

@endsection
