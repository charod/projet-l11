<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class MessageReceived extends Notification implements ShouldQueue
{
    use Queueable;

    protected $message;

    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $sender = $this->message->sender;
        $subjectLine = 'Nouveau message reçu de ' . $sender->name;
        $contextLine = '';
        $conversationRouteName = 'messages.show_conversation'; // Route par défaut pour l'e-mail

        // Charger les relations si elles ne sont pas déjà chargées
        $this->message->loadMissing('article', 'echange');

        Log::info("DEBUG MessageReceived::toMail - Message ID: {$this->message->id}, Article ID: " . ($this->message->article->id ?? 'NULL') . ", Echange ID: " . ($this->message->echange->id ?? 'NULL'));


        if ($this->message->article) {
            $subjectLine .= ' concernant l\'article : ' . ($this->message->article->name ?? 'N/A');
            $contextLine = 'Concernant l\'article : ' . ($this->message->article->name ?? 'N/A');
            $conversationRouteName = 'messages.show_conversation';
            Log::info("DEBUG MessageReceived::toMail - Detected article message. Route: {$conversationRouteName}");
        } elseif ($this->message->echange) {
            $exchangeName = $this->message->echange->name ?? 'Échange #' . $this->message->echange->id;
            $subjectLine .= ' concernant l\'échange : ' . $exchangeName;
            $contextLine = 'Concernant l\'échange : ' . $exchangeName;
            $conversationRouteName = 'messages.show_exchange_conversation';
            Log::info("DEBUG MessageReceived::toMail - Detected exchange message. Route: {$conversationRouteName}");
        } else {
            $contextLine = 'Ceci est un message général.';
            $conversationRouteName = 'messages.show_conversation';
            Log::info("DEBUG MessageReceived::toMail - Detected general message. Route: {$conversationRouteName}");
        }

        $url = route($conversationRouteName, ['conversation' => $this->message->conversation_id]);

        return (new MailMessage)
            ->subject($subjectLine)
            ->greeting("Bonjour {$notifiable->name},")
            ->line('Vous avez reçu un nouveau message de ' . $sender->name . '.')
            ->line($contextLine)
            ->action('Voir le message', $url)
            ->line('Merci d\'utiliser notre plateforme!');
    }

   public function toDatabase(object $notifiable): array
{
    $this->message->loadMissing('sender', 'article', 'echange');

    Log::debug('Notification toDatabase - Message ID: ' . $this->message->id, [
        'has_article' => $this->message->relationLoaded('article') && $this->message->article !== null,
        'article_id' => $this->message->article->id ?? 'N/A',
        'has_echange' => $this->message->relationLoaded('echange') && $this->message->echange !== null,
        'echange_id' => $this->message->echange->id ?? 'N/A',
    ]);

    $data = [
        'message_id' => $this->message->id,
        'sender_id' => $this->message->sender->id,
        'sender_name' => $this->message->sender->name,
        'conversation_id' => $this->message->conversation_id,
    ];

    $conversationRouteName = 'messages.show_conversation'; // Par défaut

    if ($this->message->article) { // <-- Est-ce que $this->message->article est TRULY non-null?
        $data['article_id'] = $this->message->article->id;
        $data['article_name'] = $this->message->article->name ?? 'N/A';
        $data['type'] = 'article_message';
        $conversationRouteName = 'messages.show_conversation';
        Log::debug('Notification toDatabase - Set as article message.');
    } elseif ($this->message->echange) { // <-- Est-ce que $this->message->echange est TRULY non-null?
        $data['echange_id'] = $this->message->echange->id;
        $data['echange_name'] = $this->message->echange->name ?? 'Échange #' . $this->message->echange->id;
        $data['type'] = 'echange_message';
        $conversationRouteName = 'messages.show_exchange_conversation';
        Log::debug('Notification toDatabase - Set as exchange message.');
    } else {
        $data['type'] = 'general_message';
        $data['subject'] = 'Message général';
        $conversationRouteName = 'messages.show_conversation';
        Log::debug('Notification toDatabase - Set as general message.');
    }

    $data['conversation_route_name'] = $conversationRouteName;

    return $data;
}

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}