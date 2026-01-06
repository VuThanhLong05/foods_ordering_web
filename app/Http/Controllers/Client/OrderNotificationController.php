<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\OrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderNotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = OrderNotification::query()
            ->latest()
            ->limit(20);

        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $guestCookie = $request->cookie('guest_cookie');
            if (!$guestCookie) {
                return response()->json([]);
            }
            $query->where('guest_cookie', $guestCookie);
        }

        return response()->json($query->get());
    }

    public function markRead($id)
    {
        $notification = OrderNotification::findOrFail($id);
        $notification->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }
}
