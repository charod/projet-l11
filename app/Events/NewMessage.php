<?php

namespace App\Events;

use App\Models\Message;     
use App\Models\Conversation; 
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel; // Utilisez PrivateChannel pour les canaux sécurisés
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewMessage implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $conversation;

    /**
     * Crée une nouvelle instance de l'événement.
     */
    public function __construct(Message $message, Conversation $conversation)
    {
        $this->message = $message;
        $this->conversation = $conversation;
    }

    /**
     * Obtient les canaux sur lesquels l'événement doit être diffusé.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // Nous utilisons un canal privé pour la conversation spécifique.
        // Seuls les utilisateurs autorisés pourront écouter ce canal.
        return [
            new PrivateChannel('chat.' . $this->conversation->id),
        ];
    }

    /**
     * Le nom sous lequel l'événement sera diffusé côté JavaScript.
     *
     * @return string
     */
    public function broadcastAs(): string
    {
        return 'message.sent'; // C'est le nom de l'événement que nous écouterons en JavaScript
    }

    /**
     * Obtient les données à diffuser.
     * Ces données seront envoyées aux écouteurs JavaScript.
     *
     * @return array
     */
    public function broadcastWith(): array
    {
        // Nous incluons les données du message, l'URL de la pièce jointe (si présente),
        // le nom et l'ID de l'expéditeur, et la date/heure formatée.
        return [
            'message' => array_merge(
                $this->message->toArray(),
                [
                    'sender_name' => $this->message->sender->name, // Nécessite que la relation 'sender' soit chargée
                    'sender_id' => $this->message->sender->id,
                    'attachment_url' => $this->message->attachment ? asset('storage/' . $this->message->attachment) : null,
                    'created_at_formatted' => $this->message->created_at->format('H:i'), // Format simple de l'heure
                    'read' => (bool) $this->message->read, // S'assurer que 'read' est un booléen
                ]
            )
        ];
    }
}