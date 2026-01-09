<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\HelpRequest;

class HelpRequestResponse extends Mailable
{
    use Queueable, SerializesModels;

    public $helpRequest;

    public function __construct(HelpRequest $helpRequest)
    {
        $this->helpRequest = $helpRequest;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Réponse à votre demande d\'aide',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.help-response', // La vue de l'e-mail
        );
    }
}