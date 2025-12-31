<?php

namespace App\Http\Controllers\Admin;

use App\Events\Chat\MessageSent;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class AdminChatController extends Controller
{
    public function index()
    {
        $conversations = Conversation::latest()->with(['messages', 'user', 'customer'])->get();

        return view('admin.chat.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        // Trả về JSON để JS render thay vì trả về View
        $messages = $conversation->messages()->oldest()->get()->map(function ($msg) {
            $msg->created_at_formatted = $msg->created_at->format('H:i d/m');
            return $msg;
        });

        return response()->json([
            'conversation' => $conversation,
            'messages' => $messages
        ]);
    }

    public function send(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'content' => 'nullable|string',
            'image'   => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif,svg|required_without:content',
        ]);

        if (!$request->filled('content') && !$request->hasFile('image')) {
            return response()->json([
                'message' => 'Phải có nội dung hoặc hình ảnh'
            ], 422);
        }

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('chat-images', 'public');
        }

        $message = Message::create([
            'conversation_id' => $request->conversation_id,
            'sender_type'     => 'admin',
            'sender_id'       => Auth::id(),
            'content'         => $request->content,
            'image'           => $imagePath,
        ]);

        $message->created_at_formatted = $message->created_at->format('H:i d/m');

        $message->refresh();

        broadcast(new MessageSent($message))->toOthers();

        return response()->json(['message' => $message]);
    }

    public function destroy(Conversation $conversation)
    {
        try {
            // 1. Lấy tất cả message có ảnh
            $messagesWithImages = $conversation->messages()
                ->whereNotNull('image')
                ->get();

            // 2. Xóa file ảnh trong storage
            foreach ($messagesWithImages as $message) {
                if (Storage::disk('public')->exists($message->image)) {
                    Storage::disk('public')->delete($message->image);
                }
            }

            // 3. Xóa toàn bộ tin nhắn
            $conversation->messages()->delete();

            // 4. Xóa cuộc hội thoại
            $conversation->delete();

            return response()->json([
                'success' => true,
                'message' => 'Phiên chat đã được kết thúc.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }
}
