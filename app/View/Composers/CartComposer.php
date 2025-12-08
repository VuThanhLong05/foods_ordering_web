<?php

namespace App\View\Composers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Services\Client\CartService;

class CartComposer
{
    protected CartService $cartService;
    protected Request $request;

    public function __construct(CartService $cartService, Request $request)
    {
        $this->cartService = $cartService;
        $this->request = $request;
    }

    public function compose(View $view)
    {
        $cart = $this->cartService->getCart($this->request);

        $cartCount = $cart
            ? $cart->items()->sum('quantity')
            : 0;

        $view->with('cartCount', $cartCount);
    }
}
