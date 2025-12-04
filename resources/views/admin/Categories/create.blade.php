@extends('layouts.layout_admin')

@section('title', 'Danh mục')

@section('content')
<h2 class="mb-3">Thêm danh mục</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ route('admin.category.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Tên danh mục</label>
                <input type="text" name="name" class="form-control" value="{{old('name')}}">
                @error('name')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Ảnh danh mục:</label> 
                <input type="file" name="image" class="form-control" value="{{old('image')}}">
                @error('image')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="3">{{old('description')}}</textarea>
                @error('description')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-success">Thêm mới</button>
            <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>

@endsection
