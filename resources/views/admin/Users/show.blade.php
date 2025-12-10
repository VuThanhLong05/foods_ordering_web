@extends('layouts.layout_admin')

@section('title', 'Chi tiết người dùng')

@section('content')

<h2 class="mb-3">Chi tiết tài khoản</h2>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <small class="text-muted">ID</small>
                            <div class="fw-bold">{{ $user->id }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <small class="text-muted">Tên</small>
                            <div class="fw-bold">{{ $user->name }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <small class="text-muted">Email</small>
                            <div class="fw-bold">{{ $user->email }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <small class="text-muted">Số điện thoại</small>
                            <div class="fw-bold">{{ $user->phone ?? 'Chưa cập nhật' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <small class="text-muted">Địa chỉ</small>
                            <div class="fw-bold">{{ $user->address ?? 'Chưa cập nhật' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <small class="text-muted">Vai trò</small>
                            <div class="fw-bold">
                                @if($user->role == 'admin')
                                <span class="badge bg-danger">Admin</span>
                                @else
                                <span class="badge bg-info">User</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-md-6">
                        <div class="border rounded p-3">
                            <small class="text-muted">Email xác thực</small>
                            <div class="fw-bold">
                                @if($user->email_verified_at)
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Đã xác thực
                                    </span>
                                    <br><small class="text-muted">{{ $user->email_verified_at->format('d/m/Y H:i') }}</small>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="bi bi-clock"></i> Chưa xác thực
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div> -->
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <small class="text-muted">Ngày tạo</small>
                            <div class="fw-bold">{{ $user->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <small class="text-muted">Cập nhật cuối</small>
                            <div class="fw-bold">{{ $user->updated_at->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
    @can('update', App\Models\User::class)
    <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-warning">
        <i class="bi bi-pencil-square"></i> Chỉnh sửa
    </a>
    @endcan
</div>

@endsection
