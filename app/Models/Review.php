<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    //
    protected $fillable = [
        'user_id',
        'order_id',
        'customer_id',
        'food_item_id',
        'quality',
        'services',
        'rating',
        'up_votes',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function foodItem()
    {
        return $this->belongsTo(FoodItem::class);
    }
    public function comments()
    {
        return $this->hasMany(Comment::class, 'review_id');
    }
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
     public function likes()
    {
        return $this->hasMany(ReviewLike::class);
    }
    public function isLikedBy($user)
    {
        if (!$user) return false;
        return $this->likes->where('user_id', $user->id)->isNotEmpty();
    }

}
