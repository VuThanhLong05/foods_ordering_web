<?php

// app/Models/Customer.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;
    // Tên bảng được xác định tự động là 'customers'

    protected $fillable = [
        'guest_cookie', 
        'name', 
        'phone', 
        'email',
        // Không cần created_at và updated_at vì chúng được quản lý tự động
    ];
    
    /**
     * Quan hệ 1:1 (Customer liên kết với một User Account)
     * Liên kết Customer.id (Khóa chính) với User.customer_id (Khóa ngoại)
     */
    public function user(): HasOne
    {
        // Khóa ngoại là 'customer_id' trong bảng 'users'
        // Khóa cục bộ là 'id' trong bảng 'customers'
        return $this->hasOne(User::class, 'customer_id', 'id');
    }


    public function orders(): HasMany
    {
        // Khóa ngoại là 'customer_id' trong bảng 'orders'
        return $this->hasMany(Order::class);
    }
}
