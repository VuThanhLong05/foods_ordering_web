@extends('layouts.layout_admin')

@section('title', 'Danh mục')

@section('content')
<h2 class="mb-3">Sửa danh mục</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ route('admin.category.update', $category->id) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Tên danh mục</label>
                <input type="text" name="name" class="form-control" value="{{$category->name}}">
                @error('name')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Hình ảnh danh mục</label> <br>
                <img id="preview" src="{{ asset('storage/' . $category->image) }}" class="mt-2 rounded" width="100" style="margin-bottom: 15px;">
                <input type="file" class="form-control" id="image" name="image">
                @error('image')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="3">{{$category->description}}</textarea>
                @error('description')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-success">Sửa</button>
            <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">Hủy</a>
        </form>

    </div>

    @endsection
