@extends('layouts.layout_admin')

@section('title', 'Món ăn')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Danh sách món ăn</h2>

        <div>
            <a title="Thêm mới món ăn" href="{{ route('admin.food_items.create') }}" class="btn btn-success">
                <i class="bi bi-file-earmark-plus"></i>
            </a>
            <a title="Món ăn đã xóa" href="{{ route('admin.food_items.deleted') }}" class="btn btn-primary">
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
                        <th scope="col">Hình ảnh</th>
                        <th scope="col">Tên món ăn</th>
                        <th scope="col">Giá</th>
                        <th scope="col " class="text-center">Thời gian chuẩn bị</th>
                        <th scope="col " class="text-center">Hoạt động</th>
                        <th scope="col">Ngày tạo</th>
                        <th scope="col" class="text-center" style="width: 130px">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($foodItems as $foodItem)
                        
                            <tr class="align-middle">
                                <th scope="row">#{{$foodItems->firstItem() + $loop->index }}</th>

                                <td class="text-center"> 
                                    <img src="{{ asset('storage/' . $foodItem->image_path) }}" alt="{{ $foodItem->name }}"
                                        class="img-fluid rounded border" style="max-height: 50px; object-fit: cover;">
                                </td>
                                <td>{{ $foodItem->name }}</td>

                                <td>{{ number_format($foodItem->price, 0, ',', '.') }} VND</td>

                                <td class="text-center">{{ $foodItem->pre_time }}</td>

                                <td class="text-center">
                                    @if ($foodItem->status)
                                        <span class="badge bg-success" ><p class=" mt-1 mb-1 " style="margin:0 19px 0 19px">Đang hoạt động</p></span>
                                    @else
                                       <span class="badge bg-danger" ><p class=" mt-1 mb-1 " style="margin:0 14px 0 14px" >Ngừng hoạt động</p></span>
                                    @endif
                                </td>

                                <td>{{ $foodItem->created_at?->format('d/m/Y H:i') ?? 'Chưa  h' }}</td>
                                
                                <td class="text-center"> 
                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        <a title="Chi tiết" href="{{ route('admin.food_items.show', $foodItem->id) }}" class="btn btn-primary "><i
                                                class="bi bi-eye"></i>
                                        </a>
                                        <a title="Chỉnh sửa" href="{{ route('admin.food_items.edit', $foodItem->id) }}" class="btn btn-warning ">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.food_items.destroy', $foodItem->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button title="Xóa" class="btn btn-danger " onclick="return confirm('Bạn có chắc chắn muốn xóa?')">
                                                <i class="bi bi-file-earmark-x"></i> 
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        
                    @endforeach
                </tbody>
            </table>
            <div>
                {{ $foodItems->links() }}
            </div>
        </div>
    </div>
@endsection