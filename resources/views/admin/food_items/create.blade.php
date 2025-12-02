@extends('layouts.layout_admin')

@section('title', 'Create Food Item')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body ">
            <form action="{{ route('admin.food_items.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <h2>Thêm Món ăn Mới</h2>
                <hr>

                <div class="mb-3">
                    <label for="name" class="form-label">Tên món ăn (<span class="text-danger">*</span>)</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" maxlength="200"
                        required>
                    @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>


                <div class="row d-flex flex-nowrap ">
                    <div class="mb-3 col-md-4">
                        <label for="category_id" class="form-label">Danh mục món ăn (<span class="text-danger">*</span>)
                        </label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="" disabled selected>Chọn danh mục</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="mb-3 col-md-4">
                        <label for="price" class="form-label">Giá (VND) (<span class="text-danger">*</span>)</label>
                        <input type="number" step="5000" class="form-control " id="price" name="price"
                            value="{{ old('price') }}" required min="0">
                        @error('price')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 col-md-4">
                        <label for="prep_time" class="form-label">Thời gian chuẩn bị (phút)</label>
                        <input type="number" class="form-control " id="prep_time" name="prep_time"
                            value="{{ old('prep_time') }}" min="0">
                        @error('prep_time')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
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
                        rows="3">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>


                <div class="mb-3 col-md-4">
                    <label class="form-label d-block">Trạng thái (<span class="text-danger">*</span>)</label>
                    <div class="form-check form-check-inline ">
                        <input class="form-check-input" type="radio" name="status" id="status_active" value="1" required
                            {{ old('status', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="status_active">
                            Hoạt động
                        </label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="status" id="status_inactive" value="0"
                            required {{ old('status', false) ? 'checked' : '' }}>
                        <label class="form-check-label" for="status_inactive">
                            Ngừng bán
                        </label>
                    </div>
                    @error('status')
                        <div class="invalid-feedback d-block d-block">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" value="1" id="is_featured" name="is_featured" {{ old('is_featured') ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_featured">
                        Là món ăn nổi bật?
                    </label>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Tạo Món Ăn</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/foodItem/create.js') }}"></script>
@endpush