@extends('layouts.layout_admin')

@section('title', 'Món ăn')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Danh sách món ăn đã xóa</h2>

        {{-- <div>
            <a href="{{ route('admin.food_items.create') }}" class="btn btn-success">
                <i class="bi bi-file-earmark-plus"></i>
            </a>
            <a href="#" class="btn btn-danger">
                <i class="bi bi-trash"></i>
            </a>
        </div> --}}
    </div>

    <div class="alert">
        @if(session('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
    </div>
    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">STT</th>
                        <th scope="col">Tên món ăn</th>
                        <th scope="col">Mô tả</th>
                        <th scope="col">Thời gian tạo</th>
                        <th scope="col">Thời gian xóa</th>
                        <th scope="col" style="width: 130px">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($deletedFoodItems as $deletedFoodItem)
                        @if($deletedFoodItem->is_deleted)
                            <tr>
                                <th scope="row">#{{ $loop->iteration }}</th>
                                <td>{{ $deletedFoodItem->name }}</td>
                                <td>{{ $deletedFoodItem->description }}</td>
                                <td>{{ $deletedFoodItem->created_at?->format('d/m/Y H:i') ?? 'Chưa xác định    ' }}</td>
                                <td>{{ $deletedFoodItem->deleted_at?->format('d/m/Y H:i') ?? 'Chưa xác định    ' }}</td>
                                <td class="d-flex flex-nowrap gap-2">
                                    {{-- <a href="{{ route('admin.food_items.restore', $deletedFoodItem->id) }}"
                                        class="btn btn-primary ">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </a> --}}

                                    <form action="{{ route('admin.food_items.restore', $deletedFoodItem->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-primary ">
                                            <i class="bi bi-arrow-clockwise"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.food_items.forceDelete', $deletedFoodItem->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger "
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn?')">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td colspan="4" class="text-center">Không có món ăn nào đã xóa</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
            <div>
                {{ $deletedFoodItems->links() }}
            </div>
        </div>
    </div>
@endsection