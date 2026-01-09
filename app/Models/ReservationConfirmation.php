<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservationConfirmation extends Model
{
    use HasFactory;

    protected $fillable = [
        'offre_echange_id',
        'user_id',
        'confirmed_at',
        'receveur_id',
        'status'
    ];

    protected $casts = [
        'confirmed_at' => 'datetime',
    ];

    public function offreEchange()
    {
        return $this->belongsTo(OffreEchange::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function receveur()
    {
        return $this->belongsTo(User::class, 'receveur_id');
    }
    public function confirmer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}