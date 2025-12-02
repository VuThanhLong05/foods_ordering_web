<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PromotionRequest;
use App\Models\Promotion;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.Promotions.index', compact('promotions'));
    }

    public function show($id)
    {
        $promotion = Promotion::findOrFail($id);
        return view('admin.Promotions.show', compact('promotion'));
    }

    public function listSoftDeletes()
    {
        $listSoftDeletes = Promotion::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(10);
        return view('admin.Promotions.listSoftDeletes', compact('listSoftDeletes'));
    }

    public function restore($id)
    {
        Promotion::withTrashed()->findOrFail($id)->restore();
        return back()->with('message', 'Khôi phục khuyến mãi thành công!');
    }

    public function create()
    {
        return view('admin.Promotions.create');
    }

    public function store(PromotionRequest $request)
    {
        Promotion::create($request->validated());
        return redirect()->route('admin.promotion.index')->with('message', 'Thêm khuyến mãi thành công!');
    }

    public function edit($id)
    {
        $promotion = Promotion::findOrFail($id);
        return view('admin.Promotions.edit', compact('promotion'));
    }

    public function update(PromotionRequest $request, $id)
    {
        $promotion = Promotion::findOrFail($id);
        $promotion->update($request->validated());

        return redirect()->route('admin.promotion.index')->with('message', 'Cập nhật khuyến mãi thành công!');
    }

    public function destroy($id)
    {
        Promotion::findOrFail($id)->delete();
        return redirect()->route('admin.promotion.index')->with('message', 'Xóa khuyến mãi thành công!');
    }

    public function forceDelete($id)
    {
        Promotion::withTrashed()->findOrFail($id)->forceDelete();
        return redirect()->route('admin.promotion.listSoftDeletes')->with('message', 'Xóa vĩnh viễn thành công!');
    }
}
