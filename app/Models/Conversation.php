<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Conversation extends Model
{
    protected $fillable = [
        'user_id',
        'customer_id',
        'order_id',
        'status',
        'last_message_at',
        'uuid',
    ];

    protected static function booted()
    {
        static::creating(function ($conversation) {
            $conversation->uuid = (string) Str::uuid();
        });
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
