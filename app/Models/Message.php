<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'recipient_id',
        'article_id',
        'echange_id',
        'content',
        'attachment_path', // <-- COHERENT avec votre DB
        'read',
        'conversation_id',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id')->withDefault();
    }

    public function echange()
    {
        return $this->belongsTo(Echange::class, 'echange_id');
    }

    /**
     * Récupère l'URL de la pièce jointe.
     * Cet accesseur sera appelé quand vous ferez $message->attachment_url
     */
    public function getAttachmentUrlAttribute()
    {
        // Utilise la colonne attachment_path
        return $this->attachment_path
            ? Storage::url($this->attachment_path) // Génère l'URL publique
            : null;
    }

    /**
     * Récupère la conversation à laquelle le Message appartient.
     */
    public function conversation() // <-- CORRIGÉ : Nom de la fonction en singulier
    {
        return $this->belongsTo(Conversation::class);
    }
    public function dispute()
    {
        return $this->belongsTo(Dispute::class);
    }
}