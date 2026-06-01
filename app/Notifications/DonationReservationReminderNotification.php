<?php

namespace App\Notifications;

use App\Models\DonationReservationsRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DonationReservationReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public DonationReservationsRequest $reservationRequest)
    {
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $donation = $this->reservationRequest->donation;
        $requesterName = $this->reservationRequest->user->name ?? 'un utilisateur';

        return (new MailMessage)
            ->subject('Rappel: il reste 12h pour valider une demande de don')
            ->greeting("Bonjour {$notifiable->name},")
            ->line("Vous avez une demande en attente pour le don \"{$donation->name}\".")
            ->line("Le délai restant pour valider est de 12h.")
            ->line("Demandeur: {$requesterName}")
            ->action('Voir le don', route('donations.show', $donation->id))
            ->line("Si vous ne validez pas à temps, la demande expirera automatiquement.");
    }

    public function toArray($notifiable): array
    {
        $donation = $this->reservationRequest->donation;

        return [
            'type' => 'donation_reservation_reminder',
            'request_id' => $this->reservationRequest->id,
            'donation_id' => $donation->id,
            'message' => 'Il reste 12h pour valider une demande de don.',
            'url' => route('donations.show', $donation->id),
        ];
    }
}
