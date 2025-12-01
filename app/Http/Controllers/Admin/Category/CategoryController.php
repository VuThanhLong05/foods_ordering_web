<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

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

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.Categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        Category::create($request->validated());
        return redirect()
            ->route('admin.category.index')
            ->with('message', 'Thêm danh mục thành công');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('admin.Categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, string $id)
    {
        $category = Category::findOrFail($id);

        $category->update($request->validated());

        return redirect()
            ->route('admin.category.index')
            ->with('message', 'Sửa danh mục thành công');
    }

    /**
     * Remove the specified resource from storage.
     */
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

        $category->forceDelete();

        return redirect()
            ->route('admin.category.listSoftDeletes')
            ->with('message', 'Xóa vĩnh viễn danh mục thành công!');
    }
}
