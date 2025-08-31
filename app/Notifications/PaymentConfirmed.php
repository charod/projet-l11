<?php
namespace App\Notifications;

use App\Models\Article;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PaymentConfirmed extends Notification implements ShouldQueue
{
    use Queueable;

    protected $article;
    protected $amount;
    protected $buyer;

    public function __construct(Article $article, $amount, User $buyer)
    {
        $this->article = $article;
        $this->amount = $amount;
        $this->buyer = $buyer;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Paiement confirmé pour votre article')
            ->greeting("Bonjour {$notifiable->name},")
            ->line("Le paiement de {$this->amount}€ a été confirmé pour l'article : {$this->article->title}.")
            ->line("L'acheteur est : {$this->buyer->name}.")
            ->action('Voir l’article', route('articles.show', $this->article->id))
            ->line('Merci d’utiliser notre plateforme !');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'article_id' => $this->article->id,
            'amount' => $this->amount,
            'buyer_id' => $this->buyer->id,
        ];
    }
}
