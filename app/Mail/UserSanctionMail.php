<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserSanctionMail extends Mailable
{
    use Queueable, SerializesModels;
public $user;
public $type;
public $reason;
    /**
     * Create a new message instance.
     */
    public function __construct($user, $type, $reason = null)
    {
        $this->user = $user;
        $this->type = $type;
        $this->reason = $reason;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
{
    $subject = $this->type === 'ban' ? 'Compte banni définitivement' : 'Avertissement et restriction de compte';
    return new Envelope(subject: $subject);
}

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(view: 'emails.sanction');
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
