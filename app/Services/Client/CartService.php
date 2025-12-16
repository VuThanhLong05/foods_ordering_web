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
        if(self::$cacheGuestId){
            return self::$cacheGuestId;
        }
        if ($request->cookie('guest_cookie')) {
            $customer = Customer::where('guest_cookie', $request->cookie('guest_cookie'))->first();
            if ($customer) {
                self::$cacheGuestId = $customer->id;
                return $customer->id;
            }
        }

    $cookie = Str::uuid()->toString();
    $customer = Customer::create([
        'guest_cookie' => $cookie
    ]);
    $request->cookies->set('guest_cookie', $cookie);
    cookie()->queue('guest_cookie', $cookie, 60 * 24 * 30);
    self::$cacheGuestId = $customer->id;
    return $customer->id;
}

    public function getCart(Request $request)
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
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
