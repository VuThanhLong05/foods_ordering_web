<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Events\MessageSent;

class ChatController extends Controller
{
    public function send(Request $request)
    {
        $message = Message::create([
            'conversation_id' => $request->conversation_id,
            'sender_type'     => $request->sender_type,
            'sender_id'       => $request->sender_id,
            'content'         => $request->content,
        ]);

        broadcast(new MessageSent($message))->toOthers();

        return response()->json($message);
    }
}
