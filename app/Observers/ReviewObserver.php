<?php

namespace App\Observers;

use App\Models\Review;
use App\Models\FoodItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReviewObserver
{
    /**
     * Handle the Review "created" event.
     */
    public function created(Review $review): void
    {
        $order = $review->order->with(['orderItem', 'orderItem.foodItem'])->where('id', $review->order_id)->first();
        $orderItem = $order->orderItem->where('food_item_id', $review->food_item_id)->first();
        DB::transaction(function () use ($review, $orderItem) {
            $foodItem = FoodItem::where('id', $orderItem->food_item_id)->first();
            $foodItem->update([
                'rating' => $foodItem->rating + $review->rating,
                'review_count' => $foodItem->review_count + 1,
            ]);
        });
    }

    /**
     * Handle the Review "updated" event.
     */
    public function updated(Review $review): void {}

    /**
     * Handle the Review "deleted" event.
     */
    public function deleted(Review $review): void
    {
        //
    }

    /**
     * Handle the Review "restored" event.
     */
    public function restored(Review $review): void
    {
        //
    }

    /**
     * Handle the Review "force deleted" event.
     */
    public function forceDeleted(Review $review): void
    {
        //
    }
}
