<?php

namespace App\Models;

use App\Enums\OffreEchangeStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OffreEchange extends Model
{
     use HasFactory;
     protected $fillable = [
        'proposeur_id',
        'receveur_id',
        'echange_propose_id',
        'description_propose_hors_bdd',
        'photos_propose_hors_bdd',
        'echange_cible_id',
        'description_cible_hors_bdd',
        'photos_cible_hors_bdd',
        'message',
        'status',
        'conversation_id',      
    ];
    protected $casts = [
        'photos_propose_hors_bdd' => 'array',
        'photos_cible_hors_bdd' => 'array',
        'status' =>OffreEchangeStatus::class,
    ];
    public function proposeur()
    {
        return $this->belongsTo(User::class, 'proposeur_id');
    }
    public function receveur()
    {
        return $this->belongsTo(User::class, 'receveur_id');
    }
    public function echangePropose()
    {
        return $this->belongsTo(Echange::class, 'echange_propose_id');
    }
    public function echangeCible()
    {
        return $this->belongsTo(Echange::class, 'echange_cible_id');
    }
    public function conversation()
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }
    
    // Accesseurs pour obtenir les infos de l'article proposé (qu'il soit en BDD ou non)
    public function getOfferedItemInfoAttribute()
    {
        if ($this->echangePropose) {
            return $this->echangePropose; // Retourne l'objet Echange
        }
        return [
            'name' => $this->description_propose_hors_bdd, // Utilise la description comme nom
            'description' => $this->description_propose_hors_bdd,
            'photos' => $this->photos_propose_hors_bdd, // Retourne les URLs des photos hors BDD
          
        ];
    }

    // Accesseurs pour obtenir les infos de l'article cible (qu'il soit en BDD ou non)
    public function getRequestedItemInfoAttribute()
    {
        if ($this->echangeCible) {
            return $this->echangeCible; // Retourne l'objet Echange
        }
        return [
            'name' => $this->description_cible_hors_bdd, // Utilise la description comme nom
            'description' => $this->description_cible_hors_bdd,
            'photos' => $this->photos_cible_hors_bdd, // Retourne les URLs des photos hors BDD
         
        ];
    }
    public function confirmations()
{
    return $this->hasMany(ReservationConfirmation::class, 'offre_echange_id');
}
}
