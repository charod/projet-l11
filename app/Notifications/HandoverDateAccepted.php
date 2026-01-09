<?php

namespace App\Notifications;

use App\Models\HandoverAppointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class HandoverDateAccepted extends Notification
{
    use Queueable;

    protected HandoverAppointment $appointment;

    /**
     * Crée une nouvelle instance de notification, recevant le créneau accepté.
     */
    public function __construct(HandoverAppointment $appointment)
    {
        $this->appointment = $appointment;
    }

    /**
     * Obtenir les canaux de livraison de la notification.
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database']; // Envoi par email et stockage dans la base de données
    }

    /**
     * Obtenir la représentation par courriel de la notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $articleName = $this->appointment->shipping->order->article->name;
        $appointmentDate = $this->appointment->appointment_at->locale(app()->getLocale())->translatedFormat('l j F Y à H\h i');

        return (new MailMessage)
            ->subject("✅ Rendez-vous de Remise Confirmé pour {$articleName}")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("Bonne nouvelle ! L'acheteur a **accepté** le créneau que vous aviez proposé pour la remise en main propre de l'article **{$articleName}**.")
            ->line("---")
            ->line("**Date et Heure Finales :** {$appointmentDate}")
            ->line("---")
            ->line("Veuillez vous préparer à rencontrer l'acheteur à la date convenue.")
            ->action('Voir les détails de la commande', route('user.sold.items')); // Redirection vers la liste des ventes
    }

    /**
     * Obtenir la représentation du tableau de la notification pour la base de données.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'handover_accepted',
            'article_name' => $this->appointment->shipping->order->article->name,
            'appointment_id' => $this->appointment->id,
            'appointment_at' => $this->appointment->appointment_at,
        ];
    }
}