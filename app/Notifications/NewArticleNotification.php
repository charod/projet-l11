<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Article; // Importez le modèle Article

class NewArticleNotification extends Notification implements ShouldQueue // Ajoutez ShouldQueue pour la mise en file d'attente
{
    use Queueable;

    // Déclarez une propriété publique pour l'article
    public Article $article;

    /**
     * Crée une nouvelle instance de notification.
     * @param Article $article
     */
    public function __construct(Article $article)
    {
        // Assurez-vous d'initialiser la propriété ici
        $this->article = $article;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Une nouvelle annonce vous attend !')
            ->line('Un nouvel article a été publié dans une catégorie qui pourrait vous intéresser.')
            ->action('Voir l\'annonce', url('/articles/' . $this->article->id))
            ->line('N\'hésitez pas à le consulter !');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'article_id' => $this->article->id,
            'article_title' => $this->article->name,
        ];
    }
}