<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Shipping; // Assurez-vous d'importer votre modèle Shipping

class ShippingLabelGeneratedToSeller extends Notification implements ShouldQueue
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
        // Le vendeur a besoin de télécharger l'étiquette
        $labelDownloadUrl = route('shipping.label.download', $this->shipping); // Nouvelle route de téléchargement

        return (new MailMessage)
                    ->subject('Bon de livraison Mondial Relay généré pour votre vente !')
                    ->greeting('Bonjour ' . $notifiable->name . ',')
                    ->line('Le bon de livraison Mondial Relay pour votre article "' . $this->shipping->order->article->name . '" (Commande #' . $this->shipping->order->id . ') a été généré avec succès.')
                    ->line('Veuillez le télécharger, l\'imprimer et le coller sur votre colis.')
                    ->action('Télécharger le Bon de Livraison', $labelDownloadUrl)
                    ->line('Numéro de suivi: ' . $this->shipping->tracking_number)
                    ->line('Déposez votre colis au point relais Mondial Relay de votre choix dans les meilleurs délais.')
                    ->line('Merci pour votre vente !');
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
            'label_url' => $this->shipping->label_url, // L'URL de l'étiquette stockée
            'message' => 'Votre bon de livraison a été généré.',
        ];
    }
}