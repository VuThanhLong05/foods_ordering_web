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
        $request->validate([
            'food_item_id' => 'required|exists:food_items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $this->cartService->getCart($request);
        $this->cartService->addItem($cart, $request->food_item_id, $request->quantity);

        return back()->with('success', 'Thêm vào giỏ hàng thành công');
    }

    public function update(Request $request, $id)
    {
        $item = CartItem::findOrFail($id);

        $quantity = max(1, (int)$request->quantity);

        $item->update([
            'quantity' => $quantity
        ]);

        return back();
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
