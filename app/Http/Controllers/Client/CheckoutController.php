<?php

namespace App\Http\Controllers\Client;

use App\Events\OrderCreated;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Promotion;
use App\Services\Client\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index(Request $request)
    {
        $cart = $this->cartService->getCart($request);

        $items = $cart->items()->with('foodItem')->get();

        if ($items->isEmpty()) {
            return redirect()
                ->route('client.cart.index')
                ->with('error', 'Giỏ hàng của bạn đang trống');
        }

        $subtotal = $items->sum(
            fn($item) =>
            $item->price * $item->quantity
        );

        $customer = Auth::check() ? Auth::user() : $cart->customer;

        return view('client.checkout.index', compact(
            'cart',
            'items',
            'subtotal',
            'customer'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',

            'payment_method' => 'required|in:cash,vnpay,momo',

            'promotion_code' => 'nullable|string|max:50',

            'pickup_time' => 'nullable|date',
            'note' => 'nullable|string|max:500',
        ]);

        $cart = $this->cartService->getCart($request);
        $items = $cart->items()->with('foodItem')->get();

        if ($items->isEmpty()) {
            return redirect()
                ->route('client.cart.index')
                ->with('error', 'Giỏ hàng của bạn đang trống');
        }

        DB::beginTransaction();

        try {
            $customer = Customer::updateOrCreate(
                [
                    'email' => $validated['email'],
                ],
                [
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'guest_cookie' => $request->cookie('guest_cookie'),
                ]
            );

            $subtotal = $items->sum(
                fn($item) =>
                $item->price * $item->quantity
            );

            $promotion = null;
            $discount = 0;

            if (!empty($validated['promotion_code'])) {

                $promotion = Promotion::where('code', $validated['promotion_code'])
                    ->where('active', true)
                    ->where(function ($q) {
                        $q->whereNull('starts_at')
                            ->orWhere('starts_at', '<=', now());
                    })
                    ->where(function ($q) {
                        $q->whereNull('ends_at')
                            ->orWhere('ends_at', '>=', now());
                    })
                    ->lockForUpdate() // chặn spam dùng mã song song
                    ->first();

                if (!$promotion) {
                    throw ValidationException::withMessages([
                        'promotion_code' => 'Mã giảm giá không hợp lệ hoặc đã hết hạn',
                    ]);
                }

                if ($subtotal < $promotion->min_order_amount) {
                    throw ValidationException::withMessages([
                        'promotion_code' => 'Đơn hàng chưa đạt giá trị tối thiểu để áp mã',
                    ]);
                }

                if (
                    $promotion->usage_limit !== null &&
                    $promotion->used_count >= $promotion->usage_limit
                ) {
                    throw ValidationException::withMessages(['Mã giảm giá đã hết lượt sử dụng']);
                }

                if ($promotion->usage_limit_per_user !== null) {

                    $usedCountByUser = Order::where('promotion_id', $promotion->id)
                        ->where('status', '!=', 'canceled')
                        ->where(function ($q) use ($customer) {
                            if (Auth::check()) {
                                $q->where('user_id', Auth::id());
                            } else {
                                $q->where('customer_id', $customer->id);
                            }
                        })
                        ->count();

                    if ($usedCountByUser >= $promotion->usage_limit_per_user) {
                        throw ValidationException::withMessages([
                            'promotion_code' => 'Bạn đã sử dụng mã giảm giá này quá số lần cho phép',
                        ]);
                    }
                }

                if ($promotion->type === 'percent') {
                    $discount = $subtotal * ($promotion->value / 100);

                    if ($promotion->max_discount_amount !== null) {
                        $discount = min($discount, $promotion->max_discount_amount);
                    }
                } else {
                    $discount = min($promotion->value, $subtotal);
                }
            }

            $total = max(0, $subtotal - $discount);
            $lastOrder = Order::latest('id')->first();
            $nextId = $lastOrder ? ($lastOrder->id + 1) : 1;
            $order = Order::create([
                'code_order'   => 'ORD-' . now()->format('Ymd') . '-' . $nextId,

                'user_id'      => Auth::id(),
                'customer_id'  => $customer->id,
                'promotion_id' => $promotion?->id,

                'subtotal' => $subtotal,
                'discount' => $discount,
                'total'    => $total,

                'status' => 'pending',

                'note' => $validated['note'] ?? null,
                'pickup_time' => $validated['pickup_time'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'food_item_id' => $item->food_item_id,
                    'name' => $item->foodItem->name,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total' => $item->price * $item->quantity,
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'amount' => $total,
                'method' => $validated['payment_method'],
                // 'status' => $validated['payment_method'] === 'cash' ? false : true,
                'status' => false,
            ]);

            if ($promotion) {
                $promotion->increment('used_count');
            }

            $cart->items()->delete();

            DB::commit();

            broadcast(new OrderCreated($order));

            if ($validated['payment_method'] === 'vnpay') {
                // dd($validated['payment_method']);.
                return redirect()->route('client.payment.vnpay', $order->id);
            }

            if ($validated['payment_method'] === 'momo') {
                return redirect()->route('client.payment.momo', $order->id);
            }

            return redirect()
                ->route('client.order.index', $order->id)
                ->with('success', 'Đặt hàng thành công');
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra');
        }
    }
}
