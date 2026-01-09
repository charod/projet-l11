<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Shipping; // Assurez-vous d'importer votre modèle Shipping

class ShippingLabelGenerated extends Notification implements ShouldQueue
{
    use Queueable;

    public Shipping $shipping;

    /**
     * Crée une nouvelle instance de notification.
     */
    public function __construct(Shipping $shipping)
    {
        $this->shipping = $shipping->load('order.article'); // Charge les relations pour un accès facile
    }

    /**
     * Obtient les canaux de notification.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Obtient la représentation mail de la notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        // L'acheteur peut vouloir voir le suivi ou confirmer la réception
        $trackingUrl = route('tracking.show', $this->shipping->tracking_number); // Créez une route pour le suivi si vous en avez une
        $orderUrl = route('orders.show', $this->shipping->order_id);

        return (new MailMessage)
                    ->subject('Votre étiquette d\'expédition Mondial Relay a été générée !')
                    ->greeting('Bonjour ' . $notifiable->name . ',')
                    ->line('Votre commande #' . $this->shipping->order->id . ' contenant "' . $this->shipping->order->article->name . '" est en cours de préparation pour l\'expédition.')
                    ->line('Le vendeur a généré l\'étiquette de transport Mondial Relay. Vous recevrez bientôt des informations de suivi.')
                    ->line('Numéro de suivi: ' . $this->shipping->tracking_number)
                    ->action('Suivre votre colis', $trackingUrl)
                    ->line('Merci d\'utiliser notre plateforme !');
    }

    /**
     * Obtient la représentation tableau de la notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->shipping->order->id,
            'tracking_number' => $this->shipping->tracking_number,
            'label_url' => $this->shipping->label_url,
            'message' => 'L\'étiquette d\'expédition pour votre commande a été générée.',
        ];
    }
}