<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class NewDisputeMessageNotification extends Notification
{
    use Queueable;
protected $dispute;
    protected $message;
    /**
     * Create a new notification instance.
     */
    public function __construct($dispute, $message)
    {
        $this->dispute = $dispute;
        $this->message = $message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouveau message sur le litige #' . $this->dispute->id)
            ->line('Vous avez reçu une nouvelle réponse concernant votre litige.')
            ->line('Message : ' . Str::limit($this->message->content, 100))
            ->action('Voir la conversation', route('disputes.show', $this->dispute->id))
            ->line('Merci d\'utiliser notre plateforme !');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
public function toArray(object $notifiable): array
    {
        return [
            'dispute_id' => $this->dispute->id,
            'message_snippet' => Str::limit($this->message->content, 50),
            'sender_name' => Auth::user()->name ?? 'Système',
            'title' => 'Nouveau message sur le litige #' . $this->dispute->id,
        ];
    }
}
