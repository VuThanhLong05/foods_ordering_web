<?php

namespace App\Http\Controllers\Client;

use App\Events\Order\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderClientController extends Controller
{
    // HỖ TRỢ: LẤY ORDER THEO ĐÚNG NGỮ CẢNH (USER / GUEST)
    protected function orderQueryByContext(Request $request)
    {
        $query = Order::query();

        if (Auth::check()) {
            $query->where('customer_id', Auth::user()->customer->id);
        } else {
            $guestCookie = $request->cookie('guest_cookie');
            if (!$guestCookie) abort(403);

            $customer = Customer::where('guest_cookie', $guestCookie)->first();
            if (!$customer) abort(403);

            $query->where('customer_id', $customer->id);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $orders = $this->orderQueryByContext($request)
            ->with(['orderItem', 'payment'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('client.orders.index', compact('orders'));
    }

    public function show(Request $request, $id)
    {
        $order = $this->orderQueryByContext($request)
            ->with(['orderItem.foodItem', 'payment'])
            ->where('id', $id)
            ->firstOrFail();

        return view('client.orders.show', compact('order'));
    }

    public function cancel(Request $request, $id)
    {
        $order = $this->orderQueryByContext($request)
            ->where('id', $id)
                ->firstOrFail();

            if ($order->status !== 'pending') {
                $msg = 'Đơn hàng không thể hủy!';
                return $request->wantsJson()
                    ? response()->json(['message' => $msg], 422)
                    : back()->with('error', $msg);
            }

            $order->update(['status' => 'canceled']);

            $notification = OrderNotification::create([
                'order_id'     => $order->id,
                'user_id'      => $order->user_id,
                'customer_id'  => $order->customer_id,
                'guest_cookie' => $order->customer?->guest_cookie,
                'type'         => 'order_status',
                'data' => [
                    'message' => "Đơn hàng #{$order->code_order} bạn đã hủy thành công.",
                ],
        ]);

        // 2. BROADCAST ĐÚNG CHUẨN
        broadcast(
            new OrderStatusUpdated($order, $notification->id)
        );

        $msg = 'Hủy đơn hàng thành công!';
        return $request->wantsJson()
            ? response()->json(['message' => $msg])
            : back()->with('success', $msg);
    }

    public function reorder(Request $request, $id)
    {
        $order = $this->orderQueryByContext($request)
            ->with('orderItem.foodItem')
            ->where('id', $id)
            ->firstOrFail();

        // LẤY CART HIỆN TẠI
        if (Auth::check()) {
            $cart = Cart::firstOrCreate([
                'customer_id' => Auth::user()->customer->id,
            ]);
        } else {
            $guestCookie = $request->cookie('guest_cookie');
            $customer = Customer::where('guest_cookie', $guestCookie)->firstOrFail();
            $cart = Cart::firstOrCreate([
                'customer_id' => $customer->id,
            ]);
        }

        // THÊM LẠI SẢN PHẨM VÀO GIỎ HÀNG
        foreach ($order->orderItem as $item) {
            CartItem::updateOrCreate(
                [
                    'cart_id'      => $cart->id,
                    'food_item_id' => $item->food_item_id,
                ],
                [
                    'price'    => $item->price,
                    'quantity' => DB::raw("quantity + {$item->quantity} -1")
                ]
            );
        }

        return redirect()
            ->route('client.cart.index')
            ->with('success', 'Đã thêm các sản phẩm vào giỏ hàng!');
    }
}
