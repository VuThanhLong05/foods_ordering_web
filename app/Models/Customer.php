<?php

// app/Models/Customer.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends Model
{
    protected $fillable = [
        'guest_cookie',
        'name',
        'phone',
        'email',
    ];

    public function user(): BelongsTo
    {
        // Quan hệ đảo ngược: Một Customer thuộc về MỘT User.
        // Eloquent sẽ tìm user có id = customer.user_id
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
