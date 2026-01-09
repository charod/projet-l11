<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserTyping implements ShouldBroadcast
{  use Dispatchable, InteractsWithSockets, SerializesModels;

    public $conversationId;
    public $userId;
    public $userName;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($conversationId, $userId, $userName)
    {
        $this->conversationId = $conversationId;
        $this->userId = $userId;
        $this->userName = $userName;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        // Il doit correspondre au canal auquel votre frontend s'abonne
        return new PrivateChannel('conversation.' . $this->conversationId); 
        // Ou un PublicChannel si vous n'utilisez pas l'authentification pour les canaux
        // return new Channel('conversation.' . $this->conversationId);
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs()
    {
        return 'TypingEvent'; // Le nom de l'événement tel qu'il sera écouté côté frontend
    }

    /**
     * Get the data to broadcast.
     *
     * @return array
     */
    public function broadcastWith()
    {
        return [
            'userId' => $this->userId,
            'userName' => $this->userName,
            'conversationId' => $this->conversationId,
        ];
    }
}