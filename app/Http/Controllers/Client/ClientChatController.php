<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Conversation;
use App\Models\Order;
use App\Models\Customer;
use App\Events\Chat\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\Chat\ConversationService;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ClientChatController extends Controller
{
    // API Load lịch sử tin nhắn
    public function history(Request $request)
    {
        $user = Auth::user();
        $guestCookie = $request->cookie('guest_cookie');

        // 1. Xác định Customer hoặc User
        $conversation = null;

        if ($user) {
            // Nếu đã đăng nhập: Tìm theo User ID
            $conversation = Conversation::where('user_id', $user->id)->first();
        } elseif ($guestCookie) {
            // Nếu là khách vãng lai: Tìm theo Cookie
            // Bước quan trọng: Đảm bảo Customer tồn tại
            $customer = Customer::firstOrCreate(
                ['guest_cookie' => $guestCookie],
            );

            $conversation = Conversation::where('customer_id', $customer->id)->first();
        }

        // 2. LOGIC QUAN TRỌNG: Nếu chưa có cuộc hội thoại -> TẠO MỚI NGAY
        if (!$conversation) {
            $conversation = Conversation::create([
                'user_id' => $user ? $user->id : null,
                'customer_id' => $user ? null : ($customer->id ?? null),
                'uuid' => (string) Str::uuid(), // Tạo UUID cho kênh Public
                // Các trường mặc định khác nếu có
            ]);
        }

        // 3. Lấy tin nhắn
        $messages = $conversation->messages()
            ->oldest()
            ->get()
            ->map(function ($msg) {
                $msg->created_at_formatted = $msg->created_at->format('H:i d/m');
                return $msg;
            });

        // 4. Trả về thông tin đầy đủ để JS bắt đầu chat ngay
        return response()->json([
            'conversation_id' => $conversation->id,
            'uuid' => $conversation->uuid,
            'messages' => $messages,
        ]);
    }

    // API Lấy danh sách đơn hàng trong ngày để báo cáo
    public function getOrders(Request $request)
    {
        $orders = collect();

        if (Auth::check()) {
            $orders = Order::where('user_id', Auth::id())
                ->where('created_at', '>=', Carbon::now()->subDays(7))
                ->withCount('orderItem')
                ->latest()
                ->get();
        } else {
            $guestCookie = $request->cookie('guest_cookie');
            if ($guestCookie) {
                $customer = Customer::where('guest_cookie', $guestCookie)->first();
                if ($customer) {
                    $orders = Order::where('customer_id', $customer->id)
                        ->where('created_at', '>=', Carbon::now()->subDays(7))
                        ->withCount('orderItem')
                        ->latest()
                        ->get();
                }
            }
        }
        $data = $orders->map(function ($order) {
            return [
                'id' => $order->id,
                'code_order' => $order->code_order,
                'total' => number_format($order->total ?? 0) . 'đ',
                'status' => $order->status,
                'time' => $order->created_at->format('d/m/Y H:i'),
                'item_count' => $order->order_item_count,
            ];
        });

        return response()->json(['orders' => $data]);
    }

    public function send(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'content' => 'nullable|string|max:2000|required_without:image',
            'image'   => 'nullable|image|max:2048|required_without:content|mimes:jpeg,png,jpg,gif,svg',
        ]);

        $conversation = Conversation::findOrFail($request->conversation_id);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('chat-images', 'public');
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_type' => Auth::check() ? 'user' : 'customer',
            'sender_id' => Auth::check()
                ? Auth::id()
                : $conversation->customer_id,
            'content' => $request->content,
            'image' => $imagePath,
        ]);

        $message->created_at_formatted = $message->created_at->format('H:i d/m');

        broadcast(new MessageSent($message))->toOthers();

        return response()->json(['message' => $message]);
    }
}
