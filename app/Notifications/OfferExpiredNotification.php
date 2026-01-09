<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class OfferExpiredNotification extends Notification
{
    use Queueable;

    protected $offer;
    protected $type; // 'payment_timeout' ou 'seller_no_response'

    public function __construct($offer, $type = 'payment_timeout')
    {
        $this->offer = $offer;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $isBuyer = $notifiable->id === $this->offer->user_id;
        $articleName = $this->offer->article->name; // Défini ici pour toMail

        if ($this->type === 'seller_no_response') {
            $subject = $isBuyer ? 'Offre expirée (sans réponse)' : 'Offre expirée (temps écoulé)';
            $line = $isBuyer 
                ? "Le vendeur n'a pas répondu à votre offre pour « {$articleName} » sous 48h. L'offre est donc annulée."
                : "Vous n'avez pas répondu à l'offre de {$this->offer->amount}€ pour « {$articleName} ». Elle est désormais expirée.";
        } else {
            $subject = $isBuyer ? 'Délai de paiement dépassé' : 'Vente annulée (non payée)';
            $line = $isBuyer 
                ? "Malheureusement, tu n’as pas payé dans les 48h. L’offre pour « {$articleName} » est annulée."
                : "L’acheteur n’a pas payé dans les 48h pour « {$articleName} ». L'article est remis en vente.";
        }

        return (new MailMessage)
            ->subject($subject)
            ->line($line)
            ->action('Voir l’article', route('articles.show', $this->offer->article))
            ->line('Merci d’utiliser notre plateforme !');
    }

    public function toArray($notifiable)
    {
        $isBuyer = $notifiable->id === $this->offer->user_id;
        $articleName = $this->offer->article->name; // <--- AJOUTÉ ICI AUSSI pour corriger l'erreur

        if ($this->type === 'seller_no_response') {
            $title = "Offre expirée";
            $message = $isBuyer 
                ? "Pas de réponse du vendeur pour « {$articleName} »." 
                : "Délai de réponse dépassé pour l'offre sur « {$articleName} ».";
        } else {
            $title = $isBuyer ? "Paiement expiré" : "Vente annulée";
            $message = $isBuyer 
                ? "Délai de paiement dépassé (48h) pour « {$articleName} »." 
                : "L'acheteur n'a pas payé pour « {$articleName} ». Article remis en vente.";
        }

        return [
            'title'   => $title,
            'message' => $message,
            'offer_id'=> $this->offer->id,
            'url'     => route('articles.show', $this->offer->article),
            'icon'    => 'bi-clock-history',
            'color'   => 'danger'
        ];
    }
}