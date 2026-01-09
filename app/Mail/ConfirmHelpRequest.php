<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\HelpRequest;

class ConfirmHelpRequest extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * L'instance de la requête d'aide.
     *
     * @var \App\Models\HelpRequest
     */
    public $helpRequest;

    /**
     * Crée une nouvelle instance de message.
     */
    public function __construct(HelpRequest $helpRequest)
    {
        $this->helpRequest = $helpRequest;
    }

    /**
     * Obtient l'enveloppe du message.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmation de réception de votre requête d\'aide',
        );
    }

    /**
     * Obtient la définition du contenu du message.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.confirm_request',
            with: [
                'helpRequest' => $this->helpRequest,
            ],
        );
    }
}