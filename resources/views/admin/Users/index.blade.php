@extends('layouts.layout_admin')

@section('title', 'Tài khoản')

@section('content')
 
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Danh sách tài khoản</h2>

        <div class="d-flex gap-2">
            @can('update', App\Models\User::class)
                <a href="{{ route('admin.user.create') }}" class="btn btn-success" title="Thêm người dùng">
                    <i class="bi bi-person-fill-add"></i>
                </a>
            @endcan
            <a href="{{ route('admin.user.listSoftDeletes') }}" class="btn btn-info" title="Thùng rác">
                <i class="bi bi-person-slash"></i>
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-center">
                        <th>STT</th>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Số điện thoại</th>
                        <th style="width:150px">Hành động</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr class="text-center">
                            <th>#{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage()}}</th>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role }}</td>
                            <td>{{ $user->phone }}</td>
                            <td class="d-flex flex-norwap gap-2 justify-content-center">
                                <a href="{{ route('admin.user.show', $user->id) }}" class="btn btn-primary" title="Chi tiết">
                                    <i class="bi bi-eye"></i>
                                </a>

                                @can('update', App\Models\User::class)
                                    <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-warning" title="Sửa">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger"
                                            onclick="return confirm('Bạn có chắc muốn dừng tài khoản này?')">
                                            <i class="bi bi-file-earmark-minus"></i>
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Chưa có người dùng nào. Hãy thêm mới!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-end">
                {{ $users->links() }}
            </div>

        </div>
    </div>

@endsection