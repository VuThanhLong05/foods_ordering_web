@extends('layouts.layout_admin')

@section('title', 'Cập nhật Hồ sơ cá nhân')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="bi bi-person-badge me-2"></i>
        Cập nhật Hồ sơ cá nhân
    </h2>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.profile.profile') }}" class="btn btn-secondary" title="Hủy chỉnh sửa">
            <i class="bi bi-x-lg"></i> Hủy
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-person-fill me-2"></i> Thông tin cơ bản
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">

                        {{-- 1. TÊN --}}
                        <div class="col-md-6">
                            <small class="text-muted d-block">Tên người dùng</small>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- 2. EMAIL --}}
                        <div class="col-md-6">
                            <small class="text-muted d-block">Email</small>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- 3. SỐ ĐIỆN THOẠI --}}
                        <div class="col-md-6">
                            <small class="text-muted d-block">Số điện thoại</small>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                            @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Vai trò</small>
                            @php
                            $roleClass = match($user->role) {
                            'owner' => 'bg-success',
                            'admin' => 'bg-danger',
                            default => 'bg-info'
                            };
                            @endphp
                            <div class="fw-bold">
                                <span class="badge {{ $roleClass }} me-2">{{ ucfirst($user->role) }}</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <small class="text-muted d-block">Địa chỉ</small>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}">
                            @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-lock me-2"></i> Thay đổi Mật khẩu (Không bắt buộc)
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mật khẩu cũ</label>
                            <input type="password" name="old_password" class="form-control">
                            @error('old_password') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mật khẩu mới</label>
                            <input type="password" name="password" class="form-control">
                            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Xác nhận mật khẩu mới</label>
                            <input type="password" name="password_confirmation" class="form-control">
                            @error('password_confirmation') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Lưu Thay Đổi
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
