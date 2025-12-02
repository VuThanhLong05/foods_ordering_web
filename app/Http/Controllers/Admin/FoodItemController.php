<?php

namespace App\Http\Controllers\Admin;
use App\Models\FoodItem;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\FoodItemRequest;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class FoodItemController extends Controller
{
    
    public function index()
    {
        //
        $foodItems = FoodItem::orderBy('created_at', 'desc')->where('is_deleted', false)->paginate(10);
        return view('admin.food_items.index', ['foodItems' => $foodItems]);
    }

   
    public function create()
    {
        
        $categories = Category::all();
        return view('admin.food_items.create', ['categories' => $categories]);
    }

    
    public function store(FoodItemRequest $request)
    {
        if($request->hasFile('image')){
           $image = $request->file('image');
           $generateImageName = time().'-'. $image->getClientOriginalName();
            $path = $image->storeAs('food_images', $generateImageName, 'public');
        } else {
            $path = null;
        }
        $food = FoodItem::create([
            'name' =>$request->input('name'),
            'description' =>$request->input('description'),
            'price' =>$request->input('price'),
            'category_id' =>$request->input('category_id'),
            'status' =>$request->input('status'),
            'pre_time' => $request->input('prep_time'),
            'is_featured' => $request->input('is_featured') ? true : false,
            'image_path' => $path,
        ]);        
        return redirect()->route('admin.food_items.index')->with('message', 'Món ăn đã được tạo thành công.');
    }


    public function show(string $slug)
    {
       $foodItem = FoodItem::with('category') ->where('slug',$slug)->firstOrFail();
        return view('admin.food_items.show',compact('foodItem'));

    }


    public function edit(string $id)
    {
        $foodItem = FoodItem::findOrFail($id);
        $categories = Category::all();
        return view('admin.food_items.edit', compact('foodItem', 'categories'));
    }


    public function update(FoodItemRequest $request, string $id)
    {
        $foodItem = FoodItem::findOrFail($id);
        if($request->hasFile('image')){
            if($foodItem->image_path){
                Storage::disk('public')->delete($foodItem->image_path);
            }
           $image = $request->file('image'); 
           $generateImageName = time().'-'. $image->getClientOriginalName();
            $path = $image->storeAs('food_images', $generateImageName, 'public');
        } else {
            $path = null;
        }
        
        $foodItem->update([
            'name' =>$request->input('name'),
            'description' =>$request->input('description'),
            'price' =>$request->input('price'),
            'category_id' =>$request->input('category_id'),
            'status' =>$request->input('status'),
            'pre_time' => $request->input('prep_time'),
            'is_featured' => $request->input('is_featured') ? true : false,
            'image_path' => $path ?? $foodItem->image_path,
        ]);
        return redirect()->route('admin.food_items.index')->with('message', 'Món ăn đã được cập nhật thành công.');
    }


    public function destroy(string $id)
    {
        $foodItem = FoodItem::findOrFail($id);
        $foodItem->is_deleted = true;
        $foodItem->deleted_at = now();
        $foodItem->save();
        return redirect()->route('admin.food_items.index')->with('message', 'Món ăn đã được xóa thành công.');
        
    }
    public function deleted() {
        $deletedFoodItems = FoodItem::where('is_deleted', true)->paginate(10);
       return view('admin.food_items.deleted', compact('deletedFoodItems')); 
    }
    public function restore(string $id) {
        $foodItem = FoodItem::findOrFail($id);
        $foodItem->is_deleted = false;
        $foodItem->deleted_at = null;
        $foodItem->save();
        return redirect()->route('admin.food_items.index')->with('message', 'Món ăn đã được khôi phục thành công.');
    }
    public function forceDelete(string $id) {
        $foodItem = FoodItem::findOrFail($id);
        Storage::disk('public')->delete($foodItem->image_path);
        $foodItem->forceDelete();
        return redirect()->route('admin.food_items.index')->with('message', 'Món ăn đã được xóa vĩnh viễn thành công.');
    }
}
