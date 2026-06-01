<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Récupérer les notifications de l'utilisateur, les plus récentes d'abord
        $notifications = $user->notifications()
            ->latest() // tri par created_at décroissant
            ->paginate(10);

        foreach ($notifications as $notification) {
            // Pour les notifications de messages, ajoutez des infos pour construire l'URL
            if ($notification->type === 'App\Notifications\MessageReceived') {
                $data = $notification->data;

                // Récupérer directement le conversation_id et le conversation_route_name
                // car ils sont déjà stockés dans les données de la notification
                $notification->conversation_id = $data['conversation_id'] ?? null;
                $notification->conversation_route_name = $data['conversation_route_name'] ?? 'messages.show_conversation'; // Fallback
                $notification->message_type = $data['type'] ?? 'general_message'; // Utile pour afficher des icônes différentes si besoin
            }
            // Ajoutez ici des conditions pour d'autres types de notifications si elles ont des logiques de redirection spécifiques
            // Par exemple, pour un litige
            elseif ($notification->type === 'App\Notifications\NewDisputeNotification' || $notification->type === 'App\Notifications\DisputeResolvedNotification') {
                $notification->dispute_id = $notification->data['dispute_id'] ?? null;
                $notification->route_name = 'disputes.show';
            }
        }

        return view('notifications.index', compact('notifications'));
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return redirect()->back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }

    /**
     * Marque une notification spécifique comme lue.
     *
     * @param string $id L'ID de la notification à marquer comme lue.
     * @return \Illuminate\Http\RedirectResponse
     */
public function markAsRead(string $id)
{
    $user = Auth::user();

    $notification = $user->notifications()->find($id);

    if (!$notification) {
        return redirect()
            ->route('notifications.index')
            ->with('error', 'Notification introuvable.');
    }

    $data = $notification->data ?? [];
    $type = $notification->type;

    // Marque comme lue => elle ne sera plus comptée dans unreadNotifications
    if (is_null($notification->read_at)) {
        $notification->markAsRead();
    }

    try {
        if ($type === 'App\Notifications\MessageReceived') {
            $conversationId = $data['conversation_id'] ?? null;
            $routeName = $data['conversation_route_name'] ?? 'messages.show_conversation';

            if ($conversationId && Route::has($routeName)) {
                return redirect()->route($routeName, [
                    'conversation' => $conversationId
                ]);
            }
        }

        if (
            $type === 'App\Notifications\NewDisputeNotification' ||
            $type === 'App\Notifications\DisputeResolvedNotification'
        ) {
            $disputeId = $data['dispute_id'] ?? null;

            if ($disputeId && Route::has('disputes.show')) {
                return redirect()->route('disputes.show', [
                    'dispute' => $disputeId
                ]);
            }
        }

    } catch (\Throwable $e) {
        Log::error('Erreur redirection notification', [
            'notification_id' => $id,
            'user_id' => $user->id,
            'type' => $type,
            'data' => $data,
            'error' => $e->getMessage(),
        ]);
    }

    return redirect()
        ->route('notifications.index')
        ->with('success', 'Notification marquée comme lue.');
}
}