<?php
// app/Notifications/DisputeResolvedNotification.php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Dispute;

class DisputeResolvedNotification extends Notification
{
    use Queueable;

    protected $dispute;

    public function __construct(Dispute $dispute)
    {
        $this->dispute = $dispute;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('Le litige #' . $this->dispute->id . ' a été résolu par notre équipe administrative.')
                    ->line('La décision a été prise en faveur de ' . $this->dispute->winner->name . '.')
                    ->action('Voir les détails du litige', url('/disputes/' . $this->dispute->id))
                    ->line('Veuillez vérifier votre portefeuille pour toute mise à jour de votre solde.');
    }

    public function toDatabase(object $notifiable): array
    {
        $winnerName = $this->dispute->winner ? $this->dispute->winner->name : 'aucune partie';
        return [
            'dispute_id' => $this->dispute->id,
            'message' => "Le litige #{$this->dispute->id} a été résolu. Décision en faveur de {$winnerName}.",
        ];
    }
}