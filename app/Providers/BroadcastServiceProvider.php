<?php
Broadcast::routes();

Broadcast::channel('chat.{articleId}.{userOne}.{userTwo}', function ($user, $articleId, $userOne, $userTwo) {
    \Log::info('Broadcast auth user:', ['id' => $user->id]);
    return (int) $user->id === (int) $userOne || (int) $user->id === (int) $userTwo;
});