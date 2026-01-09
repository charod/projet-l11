<?php

namespace App\Notifications;

use App\Models\Shipping;
use App\Models\HandoverAppointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class HandoverDateProposed extends Notification
{
    use Queueable;
    
    // Ajout des types pour une meilleure lisibilité et sécurité
    protected Shipping $shipping;
    protected HandoverAppointment $appointment;

    /**
     * Crée une nouvelle instance de notification.
     */
    // Les arguments $shipping et $appointment sont maintenant requis dans le constructeur
    public function __construct(Shipping $shipping, HandoverAppointment $appointment)
    {
        $this->shipping = $shipping;
        $this->appointment = $appointment;
    }

    /**
     * Obtenir les canaux de livraison de la notification.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Obtenir la représentation par courriel de la notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        // Utilisation de locale pour traduire la date
        $appointmentDate = $this->appointment->appointment_at->locale(app()->getLocale())->translatedFormat('l j F Y à H\h i');
        $articleName = $this->shipping->order->article->name;

        return (new MailMessage)
            ->subject("Proposition de rendez-vous pour la remise en main propre : {$articleName}")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("Le vendeur de l'article **{$articleName}** vous a proposé le créneau suivant pour la remise en main propre :")
            ->line("---")
            ->line("**Date et Heure proposée :** {$appointmentDate}")
            ->line("---")
            ->action('Accepter ou Proposer une Alternative', route('handover.respond', $this->appointment->id)) 
            ->line("Veuillez répondre au plus vite pour confirmer la transaction.");
    }

    /**
     * Obtenir la représentation du tableau de la notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}