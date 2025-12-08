<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.Categories.index', compact('categories'));
    }

    public function listSoftDeletes()
    {
        $listSoftDeletes = Category::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(10);
        return view('admin.Categories.listSoftDeletes', compact('listSoftDeletes'));
    }

    public function restore(string $id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $category->restore();
        return redirect()
            ->route('admin.category.index')
            ->with('message', 'Khôi phục danh mục thành công');
    }

    public function create()
    {
        return view('admin.Categories.create');
    }

    public function store(CategoryRequest $request)
    {
        $data = $request->validated();

        // Upload image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '-' . $image->getClientOriginalName();
            $path = $image->storeAs('category_images', $imageName, 'public');

            $data['image'] = $path;
        }

        Category::create($data);

        return redirect()
            ->route('admin.category.index')
            ->with('message', 'Thêm danh mục thành công');
    }

    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('admin.Categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, string $id)
    {
        $category = Category::findOrFail($id);
        $data = $request->validated();

        // Nếu có ảnh mới -> xóa ảnh cũ + upload ảnh mới
        if ($request->hasFile('image')) {

            // Xóa ảnh cũ nếu tồn tại
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }

            // Upload ảnh mới
            $image = $request->file('image');
            $imageName = time() . '-' . $image->getClientOriginalName();
            $path = $image->storeAs('category_images', $imageName, 'public');

            $data['image'] = $path;
        }

        $category->update($data);

        return redirect()
            ->route('admin.category.index')
            ->with('message', 'Sửa danh mục thành công');
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()
            ->route('admin.category.index')
            ->with('message', 'Xóa danh mục thành công');
    }

    public function forceDelete(string $id)
    {
        $category = Category::withTrashed()->findOrFail($id);

        // XÓA ẢNH LUÔN khi xóa vĩnh viễn
        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }

        // Xóa vĩnh viễn
        $category->forceDelete();

        return redirect()
            ->route('admin.category.listSoftDeletes')
            ->with('message', 'Xóa vĩnh viễn danh mục thành công (đã xóa luôn ảnh)!');
    }
}
