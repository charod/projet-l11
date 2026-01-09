<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Offer;

class OfferRelanceNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $offer;

    public function __construct(Offer $offer)
    {
        $this->offer = $offer;
    }

    public function via($notifiable): array
    {
        return ['mail', 'database']; // mail + notification dans l'app
    }

 
    public function toMail($notifiable): MailMessage
    {
        $expiresAt = \Carbon\Carbon::parse($this->offer->accepted_at)->addHours(48);
        $timeLeft = now()->diffForHumans($expiresAt, \Carbon\CarbonInterface::DIFF_ABSOLUTE);

        return (new MailMessage)
            ->subject('⏰ Rappel : votre offre expire dans ' . $timeLeft . ' !')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Votre offre de **' . number_format($this->offer->amount, 0, ',', ' ') . ' €** pour l’article **"' . $this->offer->article->name . '"** a été acceptée !')
            ->line('Vous avez **48h** à partir de l’acceptation pour finaliser le paiement.')
            ->line('⏳ **Temps restant : ' . $timeLeft . '**')
            ->action('Payer maintenant', route('payment.form', [
                'offer_id' => $this->offer->id,
                'article_id' => $this->offer->article_id
            ]))
            ->line('Après expiration, l’offre sera automatiquement annulée.')
            ->salutation('À très vite sur le site !');
    }

 
    public function toArray($notifiable): array
    {
        return [
            'offer_id' => $this->offer->id,
            'article_id' => $this->offer->article_id,
            'article_name' => $this->offer->article->name,
            'amount' => $this->offer->amount,
            'message' => 'Relance : votre offre de ' . number_format($this->offer->amount, 0, ',', ' ') . ' € expire bientôt !',
            'url' => route('payment.form', [
                'offer_id' => $this->offer->id,
                'article_id' => $this->offer->article_id
            ]),
            'icon' => 'bi bi-clock-history text-warning',
        ];
    }
}