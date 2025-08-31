<?php

namespace App\Notifications;

use App\Models\Shipping;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ShippingLabelGenerated2 extends Notification implements ShouldQueue
{
    use Queueable;

    public $shipping;

    public function __construct(Shipping $shipping)
    {
        $this->shipping = $shipping;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $article = $this->shipping->order->article;

        return (new MailMessage)
            ->subject('Une commande a été expédiée pour votre article !')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Une commande liée à votre article **"' . $article->name . '"** a été expédiée.')
            ->line('Numéro de suivi : **' . $this->shipping->tracking_number . '**')
            ->action('Voir le suivi', route('shipping.tracking', $this->shipping))
            ->line('Merci de votre confiance sur notre plateforme.');
    }
}
