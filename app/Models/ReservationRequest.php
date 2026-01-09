<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\ReservationRequestStatus; // Importer l'enum

class ReservationRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'echange_id',
        'requester_id',
        'owner_id',        // <-- NOUVEAU : pour le propriétaire de l'article
        'conversation_id', // <-- NOUVEAU : pour lier à la conversation
        'message',
        'status',
    ];

    protected $casts = [
        'status' => ReservationRequestStatus::class, // Caster automatiquement le statut
    ];

    public function echange()
    {
        return $this->belongsTo(Echange::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function owner() // <-- NOUVEAU : relation pour le propriétaire
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function conversation() // <-- NOUVEAU : relation pour la conversation
    {
        return $this->belongsTo(Conversation::class);
    }
}