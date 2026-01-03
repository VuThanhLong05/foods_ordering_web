<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Order extends Model
{

    use HasFactory;
    use SoftDeletes; // Kích hoạt Soft Deletes


    protected $fillable = [
        'code_order',
        'user_id',
        'customer_id',
        'promotion_id',
        'subtotal',
        'discount',
        'total',
        'status',
        'note',
        'pickup_time',
        'placed_at',
        'updated_at'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'pickup_time' => 'datetime',
        'placed_at' => 'datetime',
    ];


    public function orderItem()
    {
        return $this->hasMany(OrderItem::class);
    }


    public function payment()
    {
        return $this->hasOne(Payment::class);
    }


    public function user()
    {
        // Khóa ngoại user_id có thể null
        return $this->belongsTo(User::class);
    }


    public function customer()
    {
        // Khóa ngoại customer_id có thể null
        return $this->belongsTo(Customer::class);
    }


    public function promotion()
    {
        // Khóa ngoại promotion_id có thể null
        return $this->belongsTo(Promotion::class);
    }
    public function recalculateTotals(): void
    {
        $this->subtotal = $this->orderItem()->sum('total');

        $this->total = (float) ($this->subtotal - ($this->discount ?? 0));

        $this->save();
    }
  public function review()
  {
    return $this->hasOne(Review::class);
  }

}
