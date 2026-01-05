<?php

namespace App\Services\Client;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\FoodItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartService
{
    private static $cacheGuestId = null;
    private function getGuestCustomerId(Request $request)
    {
        $guestCookie = $request->cookie('guest_cookie');

        // Middleware đảm bảo luôn có
        return Customer::where('guest_cookie', $guestCookie)->value('id');
    }

    public function getCart(Request $request)
    {
        if (Auth::check()) {
          
            return Cart::firstOrCreate(['customer_id' => Auth::user()->customer->id]);
        }

        $customerId = $this->getGuestCustomerId($request);
        return Cart::firstOrCreate(['customer_id' => $customerId]);
    }

    public function addItem(Cart $cart, $foodItemId, $quantity)
    {
        $food = FoodItem::findOrFail($foodItemId);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('food_item_id', $foodItemId)
            ->first();

        // if ($food->status == false) {
        //     return back()->with('success', 'Sản phẩm đã hết không thể thêm vào giỏ hàng');
        // }

        if ($item) {
            $item->quantity += $quantity;
        } else {
            $item = new CartItem([
                'cart_id' => $cart->id,
                'food_item_id' => $foodItemId,
                'quantity' => $quantity,
                'price' => $food->price,
            ]);
        }

        $item->save();
        return $item;
    }

    public function clear(Cart $cart)
    {
        CartItem::where('cart_id', $cart->id)->delete();
    }
}
