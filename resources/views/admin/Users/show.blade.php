@extends('layouts.layout_admin')

@section('title', 'Chi tiết người dùng')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user mr-2"></i>
                        Chi tiết người dùng
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.user.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                        <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Chỉnh sửa
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Thông tin cơ bản
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <dl class="row">
                                        <dt class="col-sm-3">ID:</dt>
                                        <dd class="col-sm-9">{{ $user->id }}</dd>

                                        <dt class="col-sm-3">Tên:</dt>
                                        <dd class="col-sm-9">{{ $user->name }}</dd>

                                        <dt class="col-sm-3">Email:</dt>
                                        <dd class="col-sm-9">{{ $user->email }}</dd>

                                        <dt class="col-sm-3">Email đã xác thực:</dt>
                                        <dd class="col-sm-9">
                                            @if($user->email_verified_at)
                                                <span class="badge badge-success">
                                                    <i class="fas fa-check"></i> Đã xác thực
                                                </span>
                                                <br><small class="text-muted">{{ $user->email_verified_at->format('d/m/Y H:i') }}</small>
                                            @else
                                                <span class="badge badge-warning">
                                                    <i class="fas fa-clock"></i> Chưa xác thực
                                                </span>
                                            @endif
                                        </dd>

                                        <dt class="col-sm-3">Ngày tạo:</dt>
                                        <dd class="col-sm-9">{{ $user->created_at->format('d/m/Y H:i') }}</dd>

                                        <dt class="col-sm-3">Cập nhật cuối:</dt>
                                        <dd class="col-sm-9">{{ $user->updated_at->format('d/m/Y H:i') }}</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">
                                        <i class="fas fa-cogs mr-2"></i>
                                        Thao tác
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-primary">
                                            <i class="fas fa-edit"></i> Chỉnh sửa thông tin
                                        </a>
                                        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deleteModal">
                                            <i class="fas fa-trash"></i> Xóa người dùng
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-header">
                                    <h4 class="card-title">
                                        <i class="fas fa-chart-bar mr-2"></i>
                                        Thống kê
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <div class="text-center">
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $user->created_at->diffInDays(now()) }}</div>
                                        <div class="text-xs font-weight-bold text-uppercase mb-1">Ngày tham gia</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Xác nhận xóa</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Bạn có chắc chắn muốn xóa người dùng <strong>{{ $user->name }}</strong> không?
                <br><small class="text-muted">Hành động này có thể được hoàn tác.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
                <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Xóa</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
