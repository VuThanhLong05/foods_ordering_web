<?php

namespace App\Http\Controllers\Client;

use App\Models\User;
use App\Models\Order;
use App\Models\Category;
use App\Models\Customer;
use App\Models\FoodItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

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
            'category_id' => 'nullable|array',
            'category_id.*' => 'nullable|integer|exists:categories,id',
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
        $categoriesAll = Category::with('food_items')->withCount('food_items')
                        ->orderBy('food_items_count', 'desc')->get();
       //Dùng để hiển thị tất cả danh mục ở sidebar hoặc danh mục có sản phẩm được tim thấy
        $categoryIdArr = $request->category_id ?? [];
        $min = $request->min_price;
        $max = $request->max_price;
        $query = $request->input('query') ?? null;
        if (!is_null($min) && !is_null($max) && $min >= $max) {
            return back()
                ->withErrors(['min_price' => 'Giá tối thiểu phải nhỏ hơn giá tối đa.'])
                ->withInput();
        }

        $categoriesQuery = Category::with([
            'food_items' => function ($q) use ($min, $max, $query) {
                if (!is_null($min))
                    $q->where('price', '>=', $min);
                if (!is_null($max))
                    $q->where('price', '<=', $max);
                if (!is_null($query)) {
                    $q->where(function ($subQuery) use ($query) {
                        $subQuery->where('name', 'LIKE', '%' . $query . '%')
                            ->orWhere('description', 'LIKE', '%' . $query . '%');
                    });
                }   
            }
        ])->withCount('food_items')->orderBy('food_items_count', 'desc');
        //Nếu search thì lấy tất cả danh mục thỏa mãn
        if (!empty($query)) {
            $categoriesQuery->whereHas('food_items', function ($q) use ($query) {
                $q->where('name', 'LIKE', '%' . $query . '%')
                    ->orWhere('description', 'LIKE', '%' . $query . '%');
            });
            $categoriesAll = $categoriesQuery->get();
        }
        //Nếu lọc theo danh mục thì lấy các danh mục được chọn
        if (!empty($categoryIdArr)) {
            $categoriesQuery->whereIn('id', $categoryIdArr);
        }


        $categoriesFiltered = $categoriesQuery->paginate(2)->withQueryString();
        return view('client.menu.index', compact('categoriesAll', 'categoriesFiltered'));
    }

    public function detailFoodItem($slug)
    {
        $foodItem = FoodItem::where('slug', $slug)->firstOrFail();
        $relatedItems = FoodItem::where('category_id', $foodItem->category_id)->where('id', '!=', $foodItem->id)->paginate(12);
        return view('client.detailFoodItem', compact('foodItem', 'relatedItems'));
    }
    public function liveSearch(Request $request)
    {
        Log::info($request);
        try {
            $request->validate([
                'query' => 'nullable|string|max:255',
            ], [
                'query.string' => 'Từ khóa tìm kiếm không hợp lệ.',
            ]);
            $query  = $request->query('query');
            $foodItems = FoodItem::with('category')->where('name', 'LIKE', '%' . $query . '%')->limit(5)->get();
            
            return response()->json([
                'query' => $request->query,
                'success' => true,
                'message' => 'Tìm kiếm thành công',
                'foodItems' => $foodItems,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tìm kiếm',
            ]);
        }
    }
    public function profile(Request $request)
    {
        $orderQuery = Order::query()->with(['orderItem', 'payment'])->orderByDesc('created_at');
        if(Auth::check()){
            $user = Auth::user();
            $orders = $orderQuery->where('user_id', $user->id)->paginate(10);
        }
        return view('client.profile.index',compact('user','orders'));
    }

    public function updateProfile(Request $request) {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:2',
            'address' => 'nullable|string|max:255',
        ]);
        if(Auth::check()){
            $user = Auth::user();
            $user = User::findOrFail($user->id);
            $user->update([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
                'address' => $request->input('address'),
            ]);
            return redirect()->route('client.profile.index');
        }
        return redirect()->route('client.profile.index');
    }
}
