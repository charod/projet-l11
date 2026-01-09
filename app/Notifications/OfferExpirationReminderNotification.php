<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Offer;

class OfferExpirationReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $offer; // L’offre acceptée

    /**
     * Créer une nouvelle notification
     */
    public function __construct(Offer $offer)
    {
        $this->offer = $offer;
    }

    public function via($notifiable): array
    {
        return ['mail', 'database']; // mail + cloche
    }

    public function toMail($notifiable): MailMessage
    {
        $expiresAt = \Carbon\Carbon::parse($this->offer->accepted_at)->addHours(48);
        $timeLeft = now()->diffForHumans($expiresAt, \Carbon\CarbonInterface::DIFF_ABSOLUTE);

        return (new MailMessage)
            ->subject("Votre offre expire dans {$timeLeft} !")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("Votre offre de **{$this->offer->amount} €** pour **\"{$this->offer->article->name}\"** a été acceptée !")
            ->line("Temps restant : **{$timeLeft}**")
            ->action('Payer maintenant', route('payment.form', [
                'offer_id' => $this->offer->id,
                'article_id' => $this->offer->article_id
            ]))
            ->line('Après expiration, l’offre sera annulée automatiquement.')
            ->salutation('L’équipe');
    }

    public function toArray($notifiable): array
    {
        return [
            'offer_id' => $this->offer->id,
            'article_id' => $this->offer->article_id,
            'amount' => $this->offer->amount,
            'message' => 'Votre offre expire bientôt !',
            'url' => route('payment.form', [
                'offer_id' => $this->offer->id,
                'article_id' => $this->offer->article_id
            ])
        ];
    }
}