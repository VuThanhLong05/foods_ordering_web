<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
// use App\Notifications\VerifyEmailQueued;  //verify user register if use
// use Illuminate\Contracts\Auth\MustVerifyEmail;//verify user register if use
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;


class User extends Authenticatable 
// implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function customer(): HasOne
    {
        // Quan hệ 1:1: Một User có MỘT Customer.
        // Eloquent sẽ tìm customer có user_id = user.id
        return $this->hasOne(Customer::class);
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    /**
     * Gửi notification xác minh email.
     *
     * @return void
     */
//    public function sendEmailVerificationNotification() //verify user register if use
//     {
//         // Sử dụng VerifyEmailQueued thay vì notification mặc định
//         $this->notify(new VerifyEmailQueued); 
//     }
}
