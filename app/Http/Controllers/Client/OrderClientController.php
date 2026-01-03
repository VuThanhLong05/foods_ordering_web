<?php

namespace App\Http\Controllers\Client;

use App\Events\Order\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Review;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\FoodItem;
use App\Events\ReviewPosted;
use Illuminate\Http\Request;
use App\Events\OrderStatusUpdated;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class OrderClientController extends Controller
{
    public function index(Request $request)
    {
        $ordersQuery = Order::query()->with(['orderItem', 'payment'])->orderByDesc('created_at');

        if (Auth::check()) {
            // USER ĐĂNG NHẬP
            $ordersQuery->where('user_id', Auth::id());
        } else {
            // KHÁCH VÃNG LAI
            $guestCookie = $request->cookie('guest_cookie');

            if (!$guestCookie) {
                return view('client.orders.index', [
                    'orders' => collect(),
                ]);
            }

            $customer = Customer::where('guest_cookie', $guestCookie)->first();

            if (!$customer) {
                return view('client.orders.index', [
                    'orders' => collect(),
                ]);
            }

            $ordersQuery->where('customer_id', $customer->id);
        }

        $orders = $ordersQuery->paginate(10);

        return view('client.orders.index', compact('orders'));
    }

    public function show(Request $request, $id)
    {
        $orderQuery = Order::with([
            'orderItem.foodItem',
            'payment',
            'review',
            'review.comments',
        ]);

        if (Auth::check()) {
            // USER đăng nhập
            $orderQuery->where('user_id', Auth::id());
        } else {
            // KHÁCH VÃNG LAI
            $guestCookie = $request->cookie('guest_cookie');

            if (!$guestCookie) {
                abort(403);
            }

            $customer = Customer::where('guest_cookie', $guestCookie)->first();

            if (!$customer) {
                abort(403);
            }

            $orderQuery->where('customer_id', $customer->id);
        }
        $order = $orderQuery->where('id', $id)->firstOrFail();
        return view('client.orders.show', compact('order'));
    }

    public function cancel(Request $request, $id)
    {
        // Lấy order theo quyền của user hoặc customer guest
        $orderQuery = Order::query();

        if (Auth::check()) {
            $orderQuery->where('user_id', Auth::id());
        } else {
            $guestCookie = $request->cookie('guest_cookie');
            if (!$guestCookie) {
                return $request->wantsJson()
                    ? response()->json(['message' => 'Unauthorized'], 403)
                    : abort(403);
            }

            $customer = Customer::where('guest_cookie', $guestCookie)->first();
            if (!$customer) {
                return $request->wantsJson()
                    ? response()->json(['message' => 'Unauthorized'], 403)
                    : abort(403);
            }

            $orderQuery->where('customer_id', $customer->id);
        }

        $order = $orderQuery->where('id', $id)->firstOrFail();

        // Chỉ cho phép hủy khi trạng thái = pending
        if ($order->status !== 'pending') {
            $errorMessage = 'Đơn hàng không thể hủy!';
            return $request->wantsJson()
                ? response()->json(['message' => $errorMessage], 422)
                : redirect()->back()->with('error', $errorMessage);
        }

        // Cập nhật trạng thái
        $order->status = 'canceled';
        $order->save();

        broadcast(new OrderStatusUpdated($order));

        $successMessage = 'Hủy đơn hàng thành công!';
        return $request->wantsJson()
            ? response()->json(['message' => $successMessage])
            : redirect()->back()->with('success', $successMessage);
    }

    public function reorder(Request $request, $id)
    {
        // --- B1: Lấy order đúng quyền ---
        $orderQuery = Order::with('orderItem.foodItem');

        if (Auth::check()) {
            $orderQuery->where('user_id', Auth::id());
        } else {
            $guestCookie = $request->cookie('guest_cookie');

            if (!$guestCookie) abort(403);

            $customer = Customer::where('guest_cookie', $guestCookie)->first();
            if (!$customer) abort(403);

            $orderQuery->where('customer_id', $customer->id);
        }

        $order = $orderQuery->where('id', $id)->firstOrFail();


        // --- B2: Lấy hoặc tạo Cart ---
        if (Auth::check()) {
            $cart = Cart::firstOrCreate([
                'user_id' => Auth::id(),
            ]);
        } else {
            $guestCookie = $request->cookie('guest_cookie');

            // KHÔNG tạo cookie mới nếu đã có → dùng lại
            if (!$guestCookie) {
                $guestCookie = uniqid('guest_', true);
                cookie()->queue('guest_cookie', $guestCookie, 60 * 24 * 30);
            }

            $customer = Customer::firstOrCreate([
                'guest_cookie' => $guestCookie,
            ]);

            $cart = Cart::firstOrCreate([
                'customer_id' => $customer->id,
            ]);
        }


        // --- B3: Thêm lại sản phẩm vào giỏ ---
        foreach ($order->orderItem as $item) {

            $cartItem = CartItem::where([
                'cart_id'      => $cart->id,
                'food_item_id' => $item->food_item_id,
            ])->first();

            if ($cartItem) {
                // tăng số lượng nếu đã tồn tại
                $cartItem->increment('quantity', $item->quantity);
            } else {
                // thêm mới nếu chưa có
                CartItem::create([
                    'cart_id'      => $cart->id,
                    'food_item_id' => $item->food_item_id,
                    'price'        => $item->price,
                    'quantity'     => $item->quantity,
                ]);
            }
        }

        return redirect()->route('client.cart.index')->with('success', 'Đã thêm các sản phẩm vào giỏ hàng!');
    }
    public function review(Request $request, $id)
    {

        $user_id = null;
        $customer_id = null;
        $review = null;
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
            'quality' => 'nullable|string|max:500',
            'services' => 'nullable|string|max:500',
        ]);
        if (Auth::check()) {
            $user_id = Auth::id();
            $review = Review::where('user_id', $user_id);
            
        } else {
            $guestCookie = $request->cookie('guest_cookie');
            $customer_id = Customer::where('guest_cookie', $guestCookie)->first()?->id;
            $review = Review::where('customer_id', $customer_id);
        }
        $orderItems = Order::findOrFail($id)->orderItem;
        DB::transaction(function () use ($request, $user_id, $customer_id, $id, $orderItems,$review) {
            foreach ($orderItems as $item) {
                $review = Review::create([
                    'user_id' => $user_id,
                    'customer_id' => $customer_id,
                    'food_item_id' => $item->food_item_id,
                    'order_id' => $id,
                    'rating' => $request->input('rating'),
                    'quality' => $request->input('quality'),
                    'services' => $request->input('services'),
                    'comment' => $request->input('comment'),
                ]);
                $review->comments()->create([
                    'comment' => $request->input('comment'),
                ]);
                broadcast(new ReviewPosted($review));
            }
        });
        
        return redirect()->back();
    }
}
