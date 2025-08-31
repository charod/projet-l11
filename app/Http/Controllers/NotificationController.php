<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{

    public function index()
    {
        $user = Auth::user();   $notifications = $user->notifications()
        ->latest() // tri par created_at décroissant
        ->paginate(10);

foreach ($notifications as $notification) {
    if (isset($notification->data['message_id'])) {
        $message = Message::find($notification->data['message_id']);
        $notification->conversation_id = $message ? $message->conversation_id : null;
    }
}

        return view('notifications.index', compact('notifications'));
    }
    public function markAllAsRead()
{
    Auth::user()->unreadNotifications->markAsRead();

    return redirect()->back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
}

}
