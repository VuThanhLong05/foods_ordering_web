<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CartItem extends Model
{
    // use SoftDeletes;

    protected $fillable = [
        'cart_id', 'food_item_id', 'quantity', 'price'
    ];

    public function foodItem()
    {
        return $this->belongsTo(FoodItem::class);
    }
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }
}
