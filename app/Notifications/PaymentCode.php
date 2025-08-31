<?php

namespace App\Notifications;

use App\Models\Article;
use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PaymentCode extends Notification implements ShouldQueue
{
    use Queueable;

    protected $article;
    protected $transaction;

    public function __construct(Article $article, Transaction $transaction)
    {
        $this->article = $article;
        $this->transaction = $transaction;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $validationCode = $this->transaction->validation_code;
        $amount = number_format($this->transaction->amount / 100, 2, ',', ' ');

        return (new MailMessage)
            ->subject('Votre code de validation de paiement')
            ->greeting("Bonjour {$notifiable->name},")
            ->line("Merci pour votre achat ! Le paiement de **{$amount} €** pour l'article **\"{$this->article->name}\"** a été confirmé.")
            ->line("Votre code de validation est : **{$validationCode}**.")
            ->line("Ce code est nécessaire pour confirmer la réception de l'article avec le vendeur. Ne le communiquez qu'au moment de la remise en mains propres.");
    }

    public function toArray(object $notifiable): array
    {
        $validationCode = $this->transaction->validation_code;
        $amount = number_format($this->transaction->amount / 100, 2, ',', ' ');

        return [
            'article_id' => $this->article->id,
            'transaction_id' => $this->transaction->id,
            'validation_code' => $validationCode,
            'message' => "Votre paiement de {$amount} € a été confirmé pour l'article {$this->article->name}. Votre code de validation est : {$validationCode}.",
        ];
    }
}