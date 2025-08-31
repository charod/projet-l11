<?php

namespace App\Models;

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
        return $this->hasMany(Photo::class);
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
}