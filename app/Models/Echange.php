<?php

namespace App\Models;

use App\Enums\EchangeStatus;
use App\Enums\OffreEchangeStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Scout\Searchable;
use Illuminate\Support\Facades\Auth;

class Echange extends Model
{ 
    use Searchable;
    protected $fillable = [
        'name',
        'description',
        'city_id',
        'category_id',
        'user_id',
        'telephone',
        'email',
        'status',
    ];

    protected $casts = [
        'status' => EchangeStatus::class,
    ];
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
 public function photos()
{
    return $this->hasMany(Photo::class, 'echange_id');
}
    
    public function toSearchableArray()
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'description'  => $this->description,
            'category_id'  => $this->category_id,
            'city_id'      => $this->city_id,
            'category'     => optional($this->category)->name,
            'city'         => optional($this->city)->name,
        ];
    
}
public function scopeWithinRadius($query, $lat, $lng, $radius)
{
    if (!$lat || !$lng) return $query;

    $haversine = "(6371 * acos(
    cos(radians(?)) 
    * cos(radians(CAST(SUBSTRING_INDEX(cities.gps_coordinates, ',', 1) AS DECIMAL(10,7))))
    * cos(radians(CAST(SUBSTRING_INDEX(cities.gps_coordinates, ',', -1) AS DECIMAL(10,7))) - radians(?))
    + sin(radians(?)) 
    * sin(radians(CAST(SUBSTRING_INDEX(cities.gps_coordinates, ',', 1) AS DECIMAL(10,7))))
))";


    return $query
        ->select('echanges.*')
        ->selectRaw("$haversine AS distance", [$lat, $lng, $lat])
        ->join('cities', 'echanges.city_id', '=', 'cities.id')
        ->havingRaw("distance <= ?", [$radius])
        ->orderBy('distance', 'asc');
}
     public function scopeNearby($query, $lat, $lng, $radius)
    {
        return $this->scopeWithinRadius($query, $lat, $lng, $radius);
    }

        public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
    
    public function favoriteUsers()
    {
        return $this->belongsToMany(User::class, 'favorites', 'echange_id', 'user_id'); 
}
public function getMainPhotoUrlAttribute()
{
    // Check if the photos collection is not empty
    if ($this->photos->isNotEmpty()) {
        return $this->photos->first()->url;
    }

    // Return a default image URL if no photos are found
    return asset('images/default_echange_image.jpg');
}
public function articlePropose()
{
    return $this->belongsTo(Article::class, 'article_propose_id'); // Ou le nom de votre colonne
}

public function articleDemande()
{
    return $this->belongsTo(Article::class, 'article_demande_id'); // Ou le nom de votre colonne
}

public function conversations()
{
    return $this->hasMany(Conversation::class, 'echange_id');
}
public function offresEchange()
{
    return $this->hasMany(OffreEchange::class, 'echange_id');
}
public function reservations()
{
    return $this->hasMany(Reservation::class, 'echange_id');
}
public function offresRecues()
{
    return $this->hasMany(OffreEchange::class, 'echange_recu_id');
}
 public function offresProposees()
    {
        return $this->hasMany(OffreEchange::class, 'article_offert_id');
    }
    public function reports()
    {
        return $this->hasMany(Report::class, 'echange_id');
    }
  public function avis()
    {
        return $this->hasMany(Avis::class, 'echange_id');
    }
     public function getIsCompletedAttribute()
    {
        return $this->status === EchangeStatus::SOLD; // Adaptez à votre Enum
    }

    public function getFirstImageAttribute()
    {
        // Check if the photos collection is not empty
        if ($this->photos->isNotEmpty()) {
            return $this->photos->first()->url;
        }

        // Return a default image URL if no photos are found
        return asset('images/default_echange_image.jpg');
    }
public function acceptedOffre()
{
    return $this->hasOne(OffreEchange::class, 'echange_cible_id')
        ->where('status', OffreEchangeStatus::ACCEPTED);
}
public function reservationsConfirmations()
{
    // On lie l'échange à la table de confirmation via l'offre d'échange acceptée
    return $this->hasManyThrough(
        ReservationConfirmation::class, 
        OffreEchange::class, 
        'echange_cible_id', // Clé étrangère sur OffreEchange
        'offre_echange_id', // Clé étrangère sur ReservationConfirmation
        'id',               // Clé locale sur Echange
        'id'                // Clé locale sur OffreEchange
    );
}
public function scopeAvailable($query)
{
    return $query->where('status', EchangeStatus::AVAILABLE);   
}
}