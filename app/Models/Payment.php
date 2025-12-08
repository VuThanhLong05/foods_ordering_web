<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{

    use HasFactory;
    protected $fillable = [
        'order_id', 'amount', 'method', 'transaction_id', 'status', 'paid_at'
    ];
    
    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    /**
     * Quan hệ N:1 (Payment thuộc về một Order)
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
