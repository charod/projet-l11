<?php

namespace App\Notifications;

use App\Models\Dispute;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewDisputeNotification extends Notification
{
    use Queueable;
protected $dispute;
    /**
     * Create a new notification instance.
     */
        public function __construct(Dispute $dispute)
    {
        $this->dispute = $dispute;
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
                    ->line('Un nouveau litige a été ouvert pour l\'une de vos commandes.')
                    ->action('Voir le litige', url('/disputes/' . $this->dispute->id))
                    ->line('Veuillez vous connecter à votre compte pour examiner les détails.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
    public function toDatabase(object $notifiable): array
    {
        return [
            'dispute_id' => $this->dispute->id,
            'message' => 'Un nouveau litige a été ouvert pour votre article.',
        ];
    }
}
