<?php

namespace App\Notifications;

use App\Models\Shipping;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ShippingLabelGenerated extends Notification
{
    use Queueable;

    public $shipping;

    public function __construct(Shipping $shipping)
    {
        $this->shipping = $shipping;
    }

      public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Votre colis a été expédié !')
            ->line('Votre commande a été expédiée.')
            ->line('Numéro de suivi: ' . $this->shipping->tracking_number)
            ->action('Suivre mon colis', route('shipping.tracking', $this->shipping))
            ->line('Merci pour votre achat !');
    }
}