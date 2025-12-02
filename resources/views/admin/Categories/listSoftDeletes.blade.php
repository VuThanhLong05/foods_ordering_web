@extends('layouts.layout_admin')

@section('title', 'Danh mục')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Danh sách danh mục</h2>

    <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">
        Quay lại
    </a>
</div>


<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">STT</th>
                    <th scope="col">Tên danh mục</th>
                    <th scope="col">Mô tả</th>
                    <th scope="col">Thời gian xóa</th>
                    <th scope="col" style="width: 130px">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($listSoftDeletes as $listSoftDelete)
                <tr>
                    <th scope="row">#{{ $loop->iteration }}</th>
                    <td>{{ $listSoftDelete->name }}</td>
                    <td>{{ $listSoftDelete->description }}</td>
                    <td>{{ $listSoftDelete->deleted_at->format('d/m/Y H:i:s') }}</td>
                    <td>
                        <a href="{{ route('admin.category.restore', $listSoftDelete->id) }}"
                            class="btn btn-success" title="Khôi phục"><i class="bi bi-arrow-clockwise"></i></a>
                        <form action="{{ route('admin.category.forceDelete', $listSoftDelete->id) }}"
                            method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger"
                                onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?')">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        Không có danh mục nào bị xóa.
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
