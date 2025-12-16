<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FoodItem;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function home()
    {
        $categories = Category::paginate(8);
        $products = FoodItem::where('is_featured', true)->orderBy('created_at', 'desc')->where('deleted_at', null)->get();
        return view('client.index', compact('categories', 'products'));
    }

    public function getMenuFoodItem(Request $request)
    {
        $request->validate([
            'query' => 'nullable|string|max:255',
            'min_price' => 'nullable|integer|min:0',
            'max_price' => 'nullable|integer|min:0',
            'category_id' => 'nullable|integer|exists:categories,id',
        ], [
            'min_price.integer' => 'Giá tối thiểu phải là số nguyên.',
            'min_price.min' => 'Giá tối thiểu không được âm.',

            'max_price.integer' => 'Giá tối đa phải là số nguyên.',
            'max_price.min' => 'Giá tối đa không được âm.',

            'category_id.integer' => 'Mã danh mục không hợp lệ.',
            'category_id.exists' => 'Danh mục đã chọn không tồn tại.',
        ]);
       
        if ($request->filled('min_price') && $request->filled('max_price')) {
            if ($request->min_price >= $request->max_price) {
                return back()->withErrors([
                    'min_price' => 'Giá tối thiểu phải nhỏ hơn giá tối đa.',
                    'max_price' => 'Giá tối đa phải lớn hơn giá tối thiểu.',
                ])->withInput();
            }
        }

        $min = $request->min_price;
        $max = $request->max_price;
        $query = $request->input('query') ?? null;
        if (!is_null($min) && !is_null($max) && $min >= $max) {
            return back()
                ->withErrors(['min_price' => 'Giá tối thiểu phải nhỏ hơn giá tối đa.'])
                ->withInput();
        }

        $categoryId = $request->category_id;
        $categoriesAll = Category::all();
        $categoriesQuery = Category::with('food_items')->whereHas('food_items' , function ($q) use ($min, $max, $query) {
            if (!is_null($query)) {
                if (!is_null($min)) $q->where('price', '>=', $min)->where('name', 'LIKE', '%' . $query . '%')->orWhere('description', 'LIKE', '%' . $query . '%');
                if (!is_null($max)) $q->where('price', '<=', $max)->where('name', 'LIKE', '%' . $query . '%')->orWhere('description', 'LIKE', '%' . $query . '%');
                $q->where('name', 'LIKE', '%' . $query . '%')->orWhere('description', 'LIKE', '%' . $query . '%');
            }
            if (!is_null($min)) $q->where('price', '>=', $min);
            if (!is_null($max)) $q->where('price', '<=', $max);
        });
        // dd($categoriesQuery);
        // Nếu chọn category → chỉ lấy category đó
        
        if (!empty($categoryId)) {
            $categoriesQuery->where('id', $categoryId);
        }
        $categoriesFiltered = $categoriesQuery->paginate(8);
        // dd($categoriesFiltered);
        return view('client.menu.index', compact('categoriesAll', 'categoriesFiltered'));
    }

    public function detailFoodItem($slug)
    {
        $foodItem = FoodItem::where('slug', $slug)->firstOrFail();

        $relatedItems = FoodItem::where('category_id', $foodItem->category_id)->where('id', '!=', $foodItem->id)->paginate(12);
        // dd($foodItem, $relatedItems);
        return view('client.detailFoodItem', compact('foodItem', 'relatedItems'));
    }
    // public function search(Request $request)
    // {
    //     $request->validate([
    //         'query' => 'required|string|max:255',
    //         'min_price' => 'nullable|integer|min:0',
    //         'max_price' => 'nullable|integer|min:0',
    //         'category_id' => 'nullable|integer|exists:categories,id',
    //     ], [
    //         'query.required' => 'Vui lòng nhập từ khóa tìm kiếm.',
    //         'query.string' => 'Từ khóa tìm kiếm không hợp lệ.',
    //         'query.max' => 'Từ khóa tìm kiếm không được vượt quá 255 ký tự.',
    //          'min_price.integer' => 'Giá tối thiểu phải là số nguyên.',
    //         'min_price.min' => 'Giá tối thiểu không được âm.',

    //         'max_price.integer' => 'Giá tối đa phải là số nguyên.',
    //         'max_price.min' => 'Giá tối đa không được âm.',

    //         'category_id.integer' => 'Mã danh mục không hợp lệ.',
    //         'category_id.exists' => 'Danh mục đã chọn không tồn tại.',
    //     ]);
    //     $query = $request->input('query');
    //     $categoriesAll = Category::with('food_items')->whereHas('food_items', function ($q) use($query){
    //         $q->where('name', 'LIKE', '%' . $query . '%')
    //             ->orWhere('description', 'LIKE', '%' . $query . '%');
    //     })->get();
    //     $min = $request->min_price;
    //     $max = $request->max_price;

    //     if (!is_null($min) && !is_null($max) && $min >= $max) {
    //         return back()
    //             ->withErrors(['min_price' => 'Giá tối thiểu phải nhỏ hơn giá tối đa.'])
    //             ->withInput();
    //     }

    //     $categoryId = $request->category_id;
    //     // $categoriesAll = Category::all();
    //     $categoriesQuery = Category::with(['food_items' => function ($q) use ($min, $max) {
    //         if (!is_null($min)) $q->where('price', '>=', $min);
    //         if (!is_null($max)) $q->where('price', '<=', $max);
    //     }]);
    //     // Nếu chọn category → chỉ lấy category đó
    //     if (!empty($categoryId)) {
    //         $categoriesQuery->where('id', $categoryId);
    //     }
    //         $categoriesFiltered = $categoriesQuery->paginate(8);
    //         return view('client.menu.index', compact('categoriesAll', 'categoriesFiltered'));
    //     // $foodItems = FoodItem::with('category')->where('name', 'LIKE', '%' . $query . '%')
    //     //     ->orWhere('description', 'LIKE', '%' . $query . '%')
    //     //     ->paginate(12);
    //     // dd($categories);
    //     // return view('client.search.index', compact('categories', 'query'));
    // }
}
