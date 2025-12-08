<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Ramsey\Uuid\Type\Decimal;

class OrderItem extends Model
{

    use HasFactory;

    protected $fillable = [
        'order_id',
        'food_item_id',
        'name',
        'quantity',
        'price',
        'total'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'total' => 'decimal:2',
        'quantity' => 'integer',
    ];


    public function order()
    {
        return $this->belongsTo(Order::class);
    }


    public function foodItem()
    {
        return $this->belongsTo(FoodItem::class);
    }
    protected static function boot()
    {
        parent::boot();
        static::saving(function (OrderItem $item) {
            $item->calculateTotal();
        });
        static::saved(function (OrderItem $item) {
            // Đảm bảo quan hệ 'order' được tải trước khi gọi hàm
            if ($item->relationLoaded('order') && $item->order) {
                $item->order->recalculateTotals();
            } else {
                 $item->order()->first()->recalculateTotals();
            }
        });
        static::deleted(function (OrderItem $item) {
             // Đảm bảo quan hệ 'order' được tải trước khi gọi hàm (hoặc lấy lại)
            if ($item->relationLoaded('order') && $item->order) {
                $item->order->recalculateTotals();
            } else {
                 $item->order()->first()->recalculateTotals();
            }
        });

        // static::saved(function ($item) {
        //     $item->order->recalculateTotals();
        // });

        // static::deleted(function ($item) {
        //      $item->order->recalculateTotals();
        // });
        // static::updated(function ($item) {
        //     $item->recalculateItemTotals();
        // });
    }
    public function calculateTotal(): void
    {
        // Sử dụng giá cố định đã lưu trong OrderItem nhân với số lượng mới
        $this->total = $this->price * $this->quantity;
    }
}
