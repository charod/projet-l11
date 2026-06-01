<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SubscriptionExpiringSoon extends Notification
{
    use Queueable;

    protected $type; // 'Publicité' ou 'Premium'
    protected $expiryDate;

    public function __construct($type, $expiryDate)
    {
        $this->type = $type;
        $this->expiryDate = $expiryDate;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('⚠️ Action requise : Votre boost expire bientôt')
            ->greeting('Bonjour ' . $notifiable->name . ' !')
            ->line('Votre service **' . $this->type . '** arrive à échéance le ' . $this->expiryDate->format('d/m/Y à H:i') . '.')
            ->line('Ne perdez pas votre visibilité auprès des acheteurs.')
            ->action('Renouveler mon boost', route('subscriptions.index'))
            ->line('Merci de votre confiance !');
    }
}