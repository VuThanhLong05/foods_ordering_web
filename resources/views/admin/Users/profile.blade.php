@extends('layouts.layout_admin')

@section('title', 'Hồ sơ cá nhân')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="bi bi-person-badge me-2"></i>
        @if ($is_editing)
        Cập nhật Hồ sơ cá nhân
        @else
        Hồ sơ cá nhân
        @endif
    </h2>

    <div class="d-flex gap-2">
        @if (!$is_editing)
        {{-- Nút Chuyển sang chế độ Edit --}}
        <a href="{{ route('admin.user.profile', ['edit' => true]) }}" class="btn btn-primary" title="Chỉnh sửa thông tin">
            <i class="bi bi-pencil-square"></i> Chỉnh sửa
        </a>
        @else
        {{-- Nút Hủy Edit --}}
        <a href="{{ route('admin.user.profile') }}" class="btn btn-secondary" title="Hủy chỉnh sửa">
            <i class="bi bi-x-lg"></i> Hủy
        </a>
        @endif
    </div>
</div>

<div class="row">

    {{-- FORM CẬP NHẬT / THÔNG TIN CƠ BẢN --}}
    <div class="col-lg-12">
        <form action="{{ route('admin.user.update.profile') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info  text-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-person-fill me-2"></i> Thông tin cơ bản
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">

                        {{-- 1. TÊN --}}
                        <div class="col-md-6">
                            <small class="text-muted d-block">Tên người dùng</small>
                            @if ($is_editing)
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            @else
                            <div class="fw-bold fs-5">{{ $user->name }}</div>
                            @endif
                        </div>

                        {{-- 2. EMAIL --}}
                        <div class="col-md-6">
                            <small class="text-muted d-block">Email</small>
                            @if ($is_editing)
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            @else
                            <div class="fw-bold">{{ $user->email }}</div>
                            @endif
                        </div>

                        {{-- 3. SỐ ĐIỆN THOẠI --}}
                        <div class="col-md-6">
                            <small class="text-muted d-block">Số điện thoại</small>
                            @if ($is_editing)
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                            @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                            @else
                            <div class="fw-bold">{{ $user->phone ?? 'Chưa cập nhật' }}</div>
                            @endif
                        </div>

                        {{-- 4. VAI TRÒ (Chỉ hiển thị, không cho Profile tự chỉnh Role) --}}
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
                                <!-- <span class="text-muted small">| ID: {{ $user->id }}</span> -->
                            </div>
                        </div>

                        {{-- 5. ĐỊA CHỈ --}}
                        <div class="col-12">
                            <small class="text-muted d-block">Địa chỉ</small>
                            @if ($is_editing)
                            <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}">
                            @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                            @else
                            <div class="fw-bold">{{ $user->address ?? 'Chưa cập nhật' }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- CHỈ HIỂN THỊ TRƯỜNG MẬT KHẨU KHI Ở CHẾ ĐỘ EDIT --}}
            @if ($is_editing)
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
            @endif
        </form>

        {{-- THÔNG TIN HỆ THỐNG (Chỉ hiển thị khi KHÔNG ở chế độ EDIT) --}}
        @if (!$is_editing)
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-clock-history me-2"></i> Lịch sử hệ thống
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <small class="text-muted d-block">Ngày tham gia</small>
                        <div class="fw-bold">{{ $user->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Cập nhật gần nhất</small>
                        <div class="fw-bold">{{ $user->updated_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="col-md-12">
                        <small class="text-muted d-block">Trạng thái Email</small>
                        <div class="fw-bold">
                            @if($user->email_verified_at)
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle"></i> Đã xác thực
                            </span>
                            <small class="text-muted ms-2">({{ $user->email_verified_at->format('d/m/Y H:i') }})</small>
                            @else
                            <span class="badge bg-warning text-dark">
                                <i class="bi bi-clock"></i> Chưa xác thực
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection
