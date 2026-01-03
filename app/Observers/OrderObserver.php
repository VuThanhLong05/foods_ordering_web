<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\FoodItem;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        if ($order->isDirty('status') && $order->status === 'finished') {

            $order->load('orderItem.foodItem');
            foreach ($order->orderItem as $item) {
                if ($item->foodItem) {
                    Log::info('OrderObserver.updated: Đang cập nhật sold_count cho ' . $item->foodItem->name);
                    $item->foodItem->update([
                        'sold_count' => $item->foodItem->sold_count + $item->quantity,
                    
                    ]);
                    $item->foodItem->save();
                }
            }
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }
}
