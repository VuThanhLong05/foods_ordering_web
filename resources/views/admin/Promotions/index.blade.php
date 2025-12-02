@extends('layouts.layout_admin')

@section('title', 'Khuyến mãi')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Danh sách khuyến mãi</h2>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.promotion.create') }}" class="btn btn-success" title="Thêm mới">
            <i class="bi bi-file-earmark-plus"></i>
        </a>
        <a href="{{ route('admin.promotion.listSoftDeletes') }}" class="btn btn-info" title="Thùng rác">
            <i class="bi bi-trash"></i>
        </a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên KM</th>
                    <th>Mã KM</th>
                    <th>Loại</th>
                    <th>Giá trị</th>
                    <th>Bắt đầu</th>
                    <th>Kết thúc</th>
                    <th style="width:130px">Hành động</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($promotions as $promotion)
                <tr>
                    <th>#{{ $loop->iteration + ($promotions->currentPage() - 1) * $promotions->perPage() }}</th>

                    <td>{{ $promotion->name }}</td>
                    <td>{{ $promotion->code }}</td>

                    <td>{{ $promotion->type === 'percent' ? 'Giảm %' : 'Giảm tiền' }}</td>

                    <td>
                        @if($promotion->type === 'percent')
                        {{ $promotion->value }}%
                        @else
                        {{ number_format($promotion->value, 0, ',', '.') }}đ
                        @endif
                    </td>

                    <td>{{ $promotion->starts_at->format('d/m/Y') }}</td>
                    <td>{{ $promotion->ends_at->format('d/m/Y') }}</td>

                    <td class="d-flex flex-norwap gap-2">
                        <a href="{{ route('admin.promotion.show', $promotion->id) }}"
                            class="btn btn-primary" title="Chi tiết">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('admin.promotion.edit', $promotion->id) }}"
                            class="btn btn-warning" title="Sửa">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <form action="{{ route('admin.promotion.destroy', $promotion->id) }}"
                            method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger"
                                onclick="return confirm('Bạn có chắc muốn xóa khuyến mãi này?')">
                                <i class="bi bi-file-earmark-minus"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        Chưa có khuyến mãi nào. Hãy thêm mới!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-end">
            {{ $promotions->links() }}
        </div>

    </div>
</div>

@endsection
