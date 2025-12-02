@extends('layouts.layout_admin')

@section('title', 'Khuyến mãi')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Danh sách khuyến mãi đã xóa</h2>

    <a href="{{ route('admin.promotion.index') }}" class="btn btn-secondary">
        Quay lại
    </a>
</div>


<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">STT</th>
                    <th scope="col">Tên KM</th>
                    <th scope="col">Mã KM</th>
                    <th scope="col">Loại</th>
                    <th scope="col">Giá trị</th>
                    <th scope="col">Thời gian xóa</th>
                    <th scope="col" style="width: 130px">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($listSoftDeletes as $listSoftDelete)
                <tr>
                    <th scope="row">#{{ $loop->iteration + ($listSoftDeletes->currentPage() - 1) * $listSoftDeletes->perPage() }}</th>
                    <td>{{ $listSoftDelete->name }}</td>
                    <td>{{ $listSoftDelete->code }}</td>
                    <td>{{ $listSoftDelete->type === 'percent' ? 'Giảm %' : 'Giảm tiền' }}</td>
                    <td>
                        @if($listSoftDelete->type === 'percent')
                        {{ $listSoftDelete->value }}%
                        @else
                        {{ number_format($listSoftDelete->value, 0, ',', '.') }}đ
                        @endif
                    </td>
                    <td>{{ $listSoftDelete->deleted_at->format('d/m/Y H:i:s') }}</td>
                    <td>
                        <a href="{{ route('admin.promotion.restore', $listSoftDelete->id) }}"
                            class="btn btn-success" title="Khôi phục"><i class="bi bi-arrow-clockwise"></i></a>
                        <form action="{{ route('admin.promotion.forceDelete', $listSoftDelete->id) }}"
                            method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger"
                                onclick="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn khuyến mãi này?')">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Không có khuyến mãi nào bị xóa.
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
