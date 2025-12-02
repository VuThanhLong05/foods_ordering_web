@extends('layouts.layout_admin')

@section('title', 'Create Food Item')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body ">
            <form action="{{ route('admin.food_items.update',$foodItem->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT');
                <h2>Sửa Món ăn</h2>
                <hr>
                <div class="mb-3">
                    <label for="name" class="form-label">Tên món ăn (<span class="text-danger">*</span>)</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $foodItem->name }}" maxlength="200"
                        required>
                    @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>


                <div class="d-flex flex-nowrap column-gap-5">
                    <div class="mb-3 col-md-4">
                        <label for="category_id" class="form-label">Danh mục món ăn (<span class="text-danger">*</span>)
                        </label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="" disabled selected>Chọn danh mục</option>
                            @foreach ($categories as $category)
                                @if($category->id == $foodItem->category_id)
                                    <option value="{{ $category->id }}" selected>
                                        {{ $category->name }}
                                    </option>
                                @else
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                </option>
                                @endif
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="mb-3 col-md-4">
                        <label for="price" class="form-label">Giá (VND) (<span class="text-danger">*</span>)</label>
                        <input type="number" step="0.01" class="form-control " id="price" name="price"
                            value="{{ $foodItem->price }}" required min="0">
                        @error('price')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 col-md-4">
                        <label class="form-label d-block">Trạng thái (<span class="text-danger">*</span>)</label>
                        <div class="form-check form-check-inline ">
                            <input class="form-check-input" type="radio" name="status" id="status_active" value="1" required
                                {{ $foodItem->status ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_active">
                                Hoạt động
                            </label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="status_inactive" value="0"
                                required {{  $foodItem->status ? '' : 'checked' }}>
                            <label class="form-check-label" for="status_inactive">
                                Ngừng bán
                            </label>
                        </div>
                        @error('status')
                            <div class="invalid-feedback d-block d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                
                <div class="mb-3">
                    <label for="image" class="form-label">Hình ảnh món ăn</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    <img id="preview" src="" class="mt-2 rounded" width="100" style="display:none;">
                    @error('image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="description" class="form-label">Mô tả</label>
                    <textarea class="form-control" id="description" name="description"
                        rows="3">{{ $foodItem->description }}</textarea>
                    @error('description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="prep_time" class="form-label">Thời gian chuẩn bị (phút)</label>
                    <input type="number" class="form-control " id="prep_time" name="prep_time"
                        value="{{ $foodItem->pre_time }}" min="0">
                    @error('prep_time')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" value="1" id="is_featured" name="is_featured" {{ $foodItem->is_featured ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_featured">
                        Là món ăn nổi bật?
                    </label>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Sửa Món Ăn</button>
            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('assets/js/admin/foodItem/edit.js') }}"></script>
@endpush    