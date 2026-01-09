<?php

namespace App\Notifications;

use App\Models\Article;
use App\Models\SearchAlert;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SearchAlertNotification extends Notification
{
    use Queueable;
  public $searchAlert;
  public $article;
    /**
     * Create a new notification instance.
     */
    public function __construct(SearchAlert $searchAlert, Article $article)
    {
        $this->searchAlert = $searchAlert;
        $this->article = $article;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Nouvel article disponible correspondant à votre recherche !')
                    ->greeting('Bonjour ' . $notifiable->name . ',')
                    ->line('Un nouvel article est disponible sur OkazDuCoin qui correspond à votre recherche : "' . $this->searchAlert->search_query . '".')
                    ->line('Article : ' . $this->article->name)
                    ->action('Voir l\'article', url('/articles/' . $this->article->id)) // <-- Changé de /products/ à /articles/
                    ->line('N\'attendez pas, il pourrait disparaître rapidement !')
                    ->salutation('À bientôt sur OkazDuCoin !');
    }
    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
             'search_alert_id' => $this->searchAlert->id,
             'search_query' => $this->searchAlert->search_query,
             'article_id' => $this->article->id,
             'article_name' => $this->article->name,
        ];
    }
}
