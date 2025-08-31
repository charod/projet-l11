<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\UserTyping;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;

class TypingController extends Controller
{
    public function handle(Request $request)
    {
        try {
           Broadcast::event(new UserTyping(
    Auth::id(),                         // userId
    Auth::user()->name,                 // userName
    $request->input('is_typing', false), // isTyping
    $request->input('article_id'),      // articleId
    $request->input('recipient_id')     // recipientId
));
            return response()->json(['status' => 'ok']);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
