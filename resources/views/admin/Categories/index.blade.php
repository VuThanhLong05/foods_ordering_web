@extends('layouts.layout_admin')

@section('title', 'Danh mục')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Danh sách danh mục</h2>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.category.create') }}" class="btn btn-success" title="Thêm mới">
            <i class="bi bi-file-earmark-plus"></i>
        </a>
        <a href="{{ route('admin.category.listSoftDeletes') }}" class="btn btn-info" title="Thùng rác">
            <i class="bi bi-trash"></i>
        </a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">STT</th>
                    <th scope="col">Tên danh mục</th>
                    <th scope="col">Mô tả</th>
                    <th scope="col" style="width: 130px">Hành động</th>
                </tr>
            </thead>
            <tbody>
                {{-- SỬ DỤNG @forelse ĐỂ XỬ LÝ KHI DANH SÁCH TRỐNG --}}
                @forelse ($categories as $category)
                <tr>
                    {{-- Dùng $categories->firstItem() để tính STT chuẩn khi phân trang --}}
                    <th scope="row">#{{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}</th>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->description }}</td>
                    <td>
                        <a href="{{ route('admin.category.edit', $category->id) }}"
                            class="btn btn-warning section-title" title="Sửa danh mục"><i class="bi bi-pencil-square"></i></a>

                        <form action="{{ route('admin.category.destroy', $category->id) }}"
                            method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger"
                                onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?')" title="Ẩn danh mục">
                                <i class="bi bi-file-earmark-minus"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        Chưa có danh mục nào. Hãy thêm mới!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Phân trang --}}
        <div class="d-flex justify-content-end">
            {{ $categories->links() }}
        </div>
    </div>
</div>

@endsection
