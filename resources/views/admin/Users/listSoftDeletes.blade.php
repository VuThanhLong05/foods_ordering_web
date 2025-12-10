@extends('layouts.layout_admin')

@section('title', 'Tài khoản')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Tài khoản ngừng hoạt động</h2>

        <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">
            Quay lại
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>Loại</th>
                        <th>Số điện thoại</th>
                        <th scope="col">Thời gian xóa</th>
                        <th style="width:150px">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($listSoftDeletes as $listSoftDelete)
                        <tr>
                            <th>#{{ $loop->iteration + ($listSoftDeletes->currentPage() - 1) * $listSoftDeletes->perPage()}}
                            </th>
                            <td>{{ $listSoftDelete->name }}</td>
                            <td>{{ $listSoftDelete->email }}</td>
                            <td>{{ $listSoftDelete->role }}</td>
                            <td>{{ $listSoftDelete->phone }}</td>
                            <td>{{ $listSoftDelete->deleted_at->format('d/m/Y H:i:s') }}</td>
                            <td>
                               @can('update', App\Models\User::class)
                                    <a href="{{ route('admin.user.restore', $listSoftDelete->id) }}" class="btn btn-success"
                                        title="Khôi phục"><i class="bi bi-arrow-clockwise"></i></a>
                                    <form action="{{ route('admin.user.forceDelete', $listSoftDelete->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn tài khoản này?')">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Không có tài khỏa nào dừng hoạt động.
                            </td>
                        </tr>
                    @endforelse
                    <div class="d-flex justify-content-end">
                        {{ $listSoftDeletes->links() }}
                    </div>
                </tbody>
            </table>
        </div>
    </div>

@endsection