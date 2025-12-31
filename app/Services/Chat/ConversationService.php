<?php

namespace App\Services\Chat;

use App\Models\Conversation;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class ConversationService
{
    public static function getOrCreate()
    {
        // 1️⃣ User đăng nhập
        if (Auth::check()) {
            return Conversation::firstOrCreate(
                [
                    'user_id' => Auth::id(),
                    'status' => 'open',
                ],
                [
                    'last_message_at' => now(),
                ]
            );
        }

        // 2️⃣ Guest (qua cookie)
        $guestCookie = request()->cookie('guest_cookie');
        if (!$guestCookie) {
            return null;
        }

        $customer = Customer::where('guest_cookie', $guestCookie)->first();
        if (!$customer) {
            return null;
        }

        return Conversation::firstOrCreate(
            [
                'customer_id' => $customer->id,
                'status' => 'open',
            ],
            [
                'last_message_at' => now(),
            ]
        );
    }
}

