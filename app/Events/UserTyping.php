<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class UserTyping implements ShouldBroadcast
{
    public $userId;
    public $userName;
    public $isTyping;
    public $articleId;
    public $userOne;
    public $userTwo;

   public function __construct($userId, $userName, $isTyping, $articleId, $recipientId)
{
    $this->userId = $userId;
    $this->userName = $userName;
    $this->isTyping = $isTyping;
    $this->articleId = $articleId;

    $users = [$userId, $recipientId];
    sort($users);
    $this->userOne = $users[0];
    $this->userTwo = $users[1];
}
    public function broadcastOn()
    {
        return new PrivateChannel("chat.{$this->articleId}.{$this->userOne}.{$this->userTwo}");
    }

    public function broadcastAs()
    {
        return 'user.typing';
    }
}
