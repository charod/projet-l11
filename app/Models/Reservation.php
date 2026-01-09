<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
   protected $fillable = 
   [
    'user_id',  
    'echange_id',
    'offre_echange_id',
    'reserved_at',
    'expires_at',
    'notes',
    'status',
    'cancelled_at',
    'owner_confirmed_at',
    'requester_confirmed_at',
   ];
   protected $casts = 
   [
    'reserved_at' => 'datetime',
    'expires_at' => 'datetime',
    'cancelled_at' => 'datetime',
    'owner_confirmed_at' => 'datetime',
    'requester_confirmed_at' => 'datetime',
   ];
    public function user()
    {
     return $this->belongsTo(User::class);
    }
    public function echange()
    {
     return $this->belongsTo(Echange::class);
    }
    public function offreEchange()
    {
     return $this->belongsTo(OffreEchange::class);
    }
    
}
