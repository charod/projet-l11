<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HandoverAppointment extends Model
{
    use HasFactory;

    protected $table = 'handover_appointments';

    protected $fillable = [
        'shipping_id',
        'appointment_at',
        'status',
        'proposed_by',
        'rejection_reason'
    ];

    // LA LIGNE QUI MANQUAIT → C'EST ÇA QUI CONVERTIT appointment_at EN CARBON !
    protected $casts = [
        'appointment_at' => 'datetime',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    public function shipping()
    {
        return $this->belongsTo(Shipping::class);
    }
}