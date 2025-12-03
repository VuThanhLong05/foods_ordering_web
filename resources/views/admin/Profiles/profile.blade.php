@extends('layouts.layout_admin')

@section('title', 'Hồ sơ cá nhân')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="bi bi-person-badge me-2"></i>
        Hồ sơ cá nhân
    </h2>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary" title="Chỉnh sửa thông tin">
            <i class="bi bi-pencil-square"></i> Chỉnh sửa
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        {{-- THÔNG TIN CƠ BẢN (Chế độ xem) --}}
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
                        <div class="fw-bold fs-5">{{ $user->name }}</div>
                    </div>

                    {{-- 2. EMAIL --}}
                    <div class="col-md-6">
                        <small class="text-muted d-block">Email</small>
                        <div class="fw-bold">{{ $user->email }}</div>
                    </div>

                    {{-- 3. SỐ ĐIỆN THOẠI --}}
                    <div class="col-md-6">
                        <small class="text-muted d-block">Số điện thoại</small>
                        <div class="fw-bold">{{ $user->phone ?? 'Chưa cập nhật' }}</div>
                    </div>

                    {{-- 4. VAI TRÒ --}}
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

                    {{-- 5. ĐỊA CHỈ --}}
                    <div class="col-12">
                        <small class="text-muted d-block">Địa chỉ</small>
                        <div class="fw-bold">{{ $user->address ?? 'Chưa cập nhật' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- THÔNG TIN HỆ THỐNG --}}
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
    </div>
</div>

@endsection
