@extends('layouts.layout_admin')

@section('title', 'Quản lý Tài khoản')

@section('content')
    <h2 class="mb-3">Thêm Tài khoản Người dùng</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.user.store') }}" method="POST">
                @csrf
               
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tên người dùng</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        {{-- Đảm bảo dùng type="email" cho validation tốt hơn --}}
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" name="password" class="form-control" required>
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Xác nhận mật khẩu</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                        @error('password_confirmation')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                        @error('phone')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Vai trò</label>
                            <select name="role" class="form-control" required>
                                {{-- Các giá trị ENUM trong CSDL: 'owner', 'admin', 'customer' --}}
                                <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Customer (Khách hàng)
                                </option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin (Quản trị viên)
                                </option>
                                <option value="owner" {{ old('role') == 'owner' ? 'selected' : '' }}>Owner (Chủ sở hữu)</option>
                            </select>
                            @error('role')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address') }}">
                        @error('address')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">Thêm Tài khoản</button>
                    <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>

@endsection