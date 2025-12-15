<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Services\Client\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index(Request $request)
    {
        $cart = $this->cartService->getCart($request);
        $items = $cart->items()->with('foodItem')->get();

        return view('client.cart.index', compact('cart', 'items'));
    }

    public function add(Request $request)
    {
        try {
            $request->validate([
                'food_item_id' => 'required|exists:food_items,id',
                'quantity' => 'required|integer|min:1',
            ]);

            $cart = $this->cartService->getCart($request);
            $this->cartService->addItem($cart, $request->food_item_id, $request->quantity);
            $cart->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Đã thêm sản phẩm vào giỏ hàng.',
                'cart_item_total_count' => $cart->items()->sum('quantity'),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi thêm sản phẩm vào giỏ hàng.'
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $item = CartItem::with('cart')->findOrFail($id);
            $cart = $item->cart;
            $quantity = max(1, (int)$request->quantity);

            $item->update([
                'quantity' => $quantity
            ]);
            $cart->refresh();

            $subtotal = $cart->items->sum(function ($cartItem) {
                return $cartItem->price * $cartItem->quantity;
            });

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật giỏ hàng thành công.',
                'item_total_price' => $item->price * $item->quantity,
                'cart_subtotal_amount' => $subtotal,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi cập nhật giỏ hàng.'
            ], 500);
        }
    }

    public function delete($id)
    {
        CartItem::findOrFail($id)->delete();
        return back()->with('success', 'Đã xóa sản phẩm');
    }

    public function clear(Request $request)
    {
        $cart = $this->cartService->getCart($request);
        $this->cartService->clear($cart);

        return back()->with('success', 'Đã xóa toàn bộ giỏ hàng');
    }
}
