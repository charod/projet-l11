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
            Log::info("Notification $id not found for user {$user->id}. Redirecting to index.");
            return redirect()->route('notifications.index')->with('error', 'Notification introuvable.');
        }

        $notification->markAsRead();
        $data = $notification->data;

        // --- CES LOGS SONT CRUCIAUX ---
        Log::info("Notification $id marked as read. Type: {$notification->type}. Data: " . json_encode($data));

        try {
            if ($notification->type === 'App\Notifications\MessageReceived') {
                $conversationId = $data['conversation_id'] ?? null;
                $routeName = $data['conversation_route_name'] ?? null;

                Log::info("MessageReceived notification. Conversation ID: " . ($conversationId ?? 'NULL') . ", Route Name: " . ($routeName ?? 'NULL'));
                Log::info("Does route '{$routeName}' exist? " . (Route::has($routeName) ? 'Yes' : 'No'));

                if ($conversationId && $routeName && Route::has($routeName)) {
                    Log::info("Redirecting to conversation route: {$routeName} with ID: {$conversationId}");
                    return redirect()->route($routeName, ['conversation' => $conversationId]);
                }
            }
            // Ajoutez d'autres types de notifications ici si elles ont des logiques de redirection
            elseif ($notification->type === 'App\Notifications\NewDisputeNotification' || $notification->type === 'App\Notifications\DisputeResolvedNotification') {
                $disputeId = $data['dispute_id'] ?? null;
                $routeName = $data['route_name'] ?? 'disputes.show';

                Log::info("Dispute notification. Dispute ID: " . ($disputeId ?? 'NULL') . ", Route Name: " . ($routeName ?? 'NULL'));
                Log::info("Does route '{$routeName}' exist? " . (Route::has($routeName) ? 'Yes' : 'No'));

                if ($disputeId && $routeName && Route::has($routeName)) {
                    Log::info("Redirecting to dispute route: {$routeName} with ID: {$disputeId}");
                    return redirect()->route($routeName, ['dispute' => $disputeId]);
                }
            }
            // --- FIN DES LOGS CRUCIAUX ---

        } catch (\Exception $e) {
            Log::error("Erreur de redirection de notification (ID: {$notification->id}): " . $e->getMessage(), ['data' => $data, 'trace' => $e->getTraceAsString()]);
        }

        Log::info("Fallback: Redirecting to notifications index. No specific redirection path found or valid.");
        return redirect()->route('notifications.index')->with('success', 'Notification marquée comme lue.');
    }
}