<?php

namespace App\Models;

use App\Enums\ArticleStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationReservationsRequest extends Model
{
    use HasFactory;
    protected $table = 'donation_reservations_requests';
protected $dates = ['requested_at'];    protected $fillable = [
        'donation_id',
        'user_id',
        'status', // 'pending', 'accepted', 'rejected'
        'requested_at',
        'accepted_at', // Nouvelle colonne pour stocker le timestamp d'acceptation
        'reminder_sent_at',
        
    ];
    protected $casts = [
        'requested_at' => 'datetime',
        'accepted_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
    ];
   public function donation()
{
    return $this->belongsTo(Donation::class, 'donation_id');
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }

  public function isExpired(): bool
    {
        // Logique de vérification (à implémenter)
        $expiryTime = now()->subHours(24);
        
        if ($this->status === 'pending') {
            return $this->requested_at->lessThan($expiryTime);
        }
        
        if ($this->status === 'accepted') {
            // Assurez-vous d'avoir une colonne 'accepted_at'
            return $this->accepted_at->lessThan($expiryTime);
        }
        
        return false;
    }

    /**
     * Logique d'expiration et de mise à jour du statut du Don.
     */
    public function expireRequest(): void
    {
        if ($this->isExpired()) {
            
            $donation = $this->donation;
            $previousStatus = $this->status; // pending ou accepted

            $this->status = 'expired';
            $this->save(); // Cette méthode existe sur le Modèle !
            
            $hasRemainingPendingRequests = $donation->donationReservationsRequests()
                                                      ->where('status', 'pending')
                                                      ->exists();

            // CAS 1 : C'est la RÉSERVATION (status: accepted) qui a expiré
            if ($previousStatus === 'accepted') {
                
                $newStatus = $hasRemainingPendingRequests 
                           ? ArticleStatus::PENDING 
                           : ArticleStatus::AVAILABLE;
                           
                $donation->update(['status' => $newStatus]);
            } 
            
            // CAS 2 : C'est une simple DEMANDE (status: pending) qui a expiré
            else if ($previousStatus === 'pending') {
                // Si c'était la DERNIÈRE demande en attente, le don retourne à AVAILABLE.
                if (!$hasRemainingPendingRequests) {
                     $donation->update(['status' => ArticleStatus::AVAILABLE]);
                }
            }
        }
    }
    
}
