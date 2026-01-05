<?php

namespace App\Http\Controllers\Client;

use App\Models\Order;
use App\Models\Review;
use App\Models\Customer;
use App\Events\ReviewPosted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ClientReviewController extends Controller
{
    public function store(Request $request, $id)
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
        DB::transaction(function () use ($request, $user_id, $customer_id, $id, $orderItems, $review) {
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

        return redirect()->back()->with('success', 'Đánh giá thành công');
    }
    public function toggleLike(Request $request, $id)
    {
       
        $review = Review::findOrFail($id);
        $user = Auth::check() ? Auth::user() : null;
        if (!$user) {
            return response()->json(['message' => 'Vui lòng đăng nhập'], 401);
        }

        $existingLike = $review->likes()->where('user_id', $user->id)->first();
        if ($existingLike) {
            $existingLike->delete(); 
            $review->update(['up_votes' => $review->up_votes - 1]);
            $review->save();
            $liked = false;
        } else {
            $review->likes()->create(['user_id' => $user->id]); 
            $review->update(['up_votes' => $review->up_votes + 1]);
            $review->save();
            $liked = true;
        }

        $newCount = $review->likes()->count();

        return response()->json([
            'liked' => $liked,
            'likes_count' => $newCount
        ]);
    }
}
