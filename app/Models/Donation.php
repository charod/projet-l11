<?php

namespace App\Models;

use App\Enums\ArticleStatus;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'name',
        'description',
        'city_id',
        'category_id',
        'user_id',
        'email',
        'telephone',
        'status',
        'completed_at',
        'reserved_by',
        'reserved_at',
    ];
    protected $casts = [
        'status' => ArticleStatus::class,
        'completed_at' => 'datetime',
        'reserved_at' => 'datetime',
    ];
  public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
public function photos()
{
    return $this->hasMany(Photo::class, 'donation_id');
}
public function messages()
{
    return $this->hasMany(Message::class);
}

public function isReservationExpired(): bool
    {
        // Seules les demandes en attente ('pending') peuvent expirer
        if ($this->status !== 'pending' || !$this->reserved_at) {
            return false;
        }

        // Le délai est de 48 heures (2 jours)
        return $this->reserved_at->addHours(48)->isPast();
    }
    public function cancelExpiredReservation(): void
    {
        if ($this->isReservationExpired()) {
            $this->status = ArticleStatus::AVAILABLE;// Remis à disposition
            $this->reserved_by = null;
            $this->reserved_at = null;
            $this->save();
        }
    }
public function donationReservationsRequests()
{
    return $this->hasMany(DonationReservationsRequest::class, 'donation_id');
}
public function reserver()
{

    return $this->hasOneThrough(
        User::class, 
        DonationReservationsRequest::class, 
        'donation_id', 
        'id', 
        'id',
        'user_id' 
    )->where('donation_reservations_requests.status', 'accepted');
}
public function acceptedReservationRequest()
{
    return $this->hasOne(DonationReservationsRequest::class, 'donation_id')
        ->where('status', 'accepted');
}
public function scopeAvailable($query)
{
 return $query
    ->where('status', ArticleStatus::AVAILABLE)
    ->whereNull('reserved_by');
}
}
