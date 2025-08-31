<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MessageReceived extends Notification 
{
    use Queueable;
protected $message;
    /**
     * Create a new notification instance.
     */
    public function __construct(Message $message)
    {
        $this->message = $message;
    }
 

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
 
    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
{
    $sender  = $this->message->sender;
    $article = $this->message->article;
    $url = route('messages.show_conversation', ['conversation' => $this->message->conversation_id]);

    return (new MailMessage)
        ->subject('Nouveau message reçu de ' . $sender->name)
        ->greeting("Bonjour {$notifiable->name},")
        ->line('Vous avez reçu un nouveau message de ' . $sender->name . '.')
        ->line('Concernant l\'article : ' . $article->title)
        ->action('Voir le message', $url)
        ->line('Merci d\'utiliser notre plateforme!');
}


    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
        'message_id' => $this->message->id,
            'sender_id' => $this->message->sender_id,
          
        ];
    }
    public function via(object $notifiable): array
    {
         return ['mail', 'database'];
    }
    public function toDatabase(object $notifiable): array
    {
        return [
            'message_id' => $this->message->id,
            'sender_id' => $this->message->sender->id,
            'article_id' => $this->message->article_id,
            'sender_name' => $this->message->sender->name,
         
        ];
    }
}
