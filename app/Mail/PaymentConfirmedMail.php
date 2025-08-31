<?php

namespace App\Mail;

use App\Models\Article;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentConfirmedMail extends Mailable
{use Queueable, SerializesModels;

    public $article;
    public $amount;
    public $buyer;
    public $seller;

    public function __construct(Article $article, $amount, User $buyer, User $seller)
    {
        $this->article = $article;
        $this->amount = $amount;
        $this->buyer = $buyer;
        $this->seller = $seller;
    }

    public function build()
    {
        return $this->subject('Confirmation de paiement reçu')
            ->view('emails.payment_confirmed');
    }
}