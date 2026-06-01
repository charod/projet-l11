<?php

namespace App\Models;

use App\Enums\ArticleStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable; // 👈 Assurez-vous d'avoir cette ligne
use Illuminate\Support\Facades\Auth;

class Article extends Model
{
    // Ajoutez le trait Searchable ici
    use HasFactory, Searchable;

    protected $fillable = [
        'name',
        'description',
        'price',
        'user_id',
        'category_id',
        'city_id',
        'telephone',
        'email',
        'is_sold',
        'status', 
        'is_featured',
        'featured_until',
        'is_urgent',
        'urgent_until',
        'package_size_profile', // 👈 Ajout du champ package_size_profile
        'type_remise',
        'state'
    ];

    protected $casts = [
        'status' => \App\Enums\ArticleStatus::class,
        'is_sold' => 'boolean',
        'is_featured' => 'boolean', // 👈 Indispensable pour le tri
        'featured_until' => 'datetime',
        'is_urgent' => 'boolean',
        'urgent_until' => 'datetime',
       'price' => 'decimal:2', // 👈 Assurez-vous que le prix est casté en nombre

    ];

  protected $appends = ['shipping', 'primary_photo_url'];

    // --- MeiliSearch Configuration ---

    /**
     * Get the indexable data array for the model.
     * C'est la partie la plus importante pour la recherche.
     * Elle définit ce qui sera indexé par MeiliSearch.
     * Assurez-vous d'inclure les champs de recherche, de filtrage et de tri.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray()
    {
        return [
            'id'            => (int) $this->id,
            'name'          => $this->name,
            'description'   => $this->description,
            'price'         => (float) $this->price, // 👈 Ajout du prix
            'is_featured'   => (bool) $this->is_featured, // 👈 Ajout de 'is_featured' pour le tri
            'category_id'   => (int) $this->category_id,
            'city_id'       => (int) $this->city_id,
            'user_id'       => (int) $this->user_id,
            'status'        => $this->status,
        ];
    }
    
    // --- Relations Eloquent ---

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
    
    public function photos()
    {
        return $this->hasMany(Photo::class, 'article_id');
    }

    public function getShippingAttribute()
    {
        return $this->order()
            ->where('status', 'shipped')
            ->with('shipping')
            ->get()
            ->pluck('shipping')
            ->filter()
            ->first();
    }

    public function order()
    {
        return $this->hasOne(Order::class);
    }

// app/Models/Article.php
public function getMainPhotoAttribute()
{
    return $this->photos->isNotEmpty()
        ? $this->photos->first()->url   // ← URL complète
        : asset('images/default-article.png');
}
public function getFirstImageAttribute()
    {
        if ($this->photos->isNotEmpty()) {
            return $this->photos->first()->url;
        }
        return asset('images/default-article.png');
    }
    public function getPrimaryPhotoUrlAttribute()
    {
        if ($this->photos->isNotEmpty()) {
            return asset('storage/' . $this->photos->first()->path); // Cette ligne était problématique si 'path' n'existait pas ou si 'asset()' était appelé à nouveau
        }
        return 'URL_de_votre_image_par_defaut';
    }
    public function avis()
    {
        return $this->hasMany(Avis::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function images()
    {
        return $this->hasMany(Photo::class);
    }


    public function messages()
    {
        return $this->hasMany(Message::class);
    }

   
public function scopeNearby($query, $lat, $lng, $radius)
{
    if (!$lat || !$lng) return $query;

    // Expression pour extraire lat et lng de la colonne gps_coordinates (ex: "48.8566,2.3522")
    $latExpr = "CAST(SUBSTRING_INDEX(cities.gps_coordinates, ',', 1) AS DECIMAL(10,7))";
    $lngExpr = "CAST(SUBSTRING_INDEX(cities.gps_coordinates, ',', -1) AS DECIMAL(10,7))";

    $haversine = "(6371 * acos(
        cos(radians(?))
      * cos(radians($latExpr))
      * cos(radians($lngExpr) - radians(?))
      + sin(radians(?))
      * sin(radians($latExpr))
    ))";

    return $query
        ->join('cities', 'articles.city_id', '=', 'cities.id')
        // On spécifie articles.* pour éviter que l'ID de la ville n'écrase l'ID de l'article
        ->select('articles.*') 
        ->selectRaw("$haversine AS distance", [$lat, $lng, $lat])
        ->having("distance", "<=", $radius)
        ->orderBy('distance', 'asc');
}
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
    
    public function isFavoriteBy(User $user)
    {
        return $this->favorites()->where('user_id', $user->id)->exists();
    }
    
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    public function offers()
    {
        return $this->hasMany(Offer::class);
    }
    
    public function seller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

   

    public function getIsPaidAttribute()
    {
        return $this->transaction()->where('status', 'paid')->exists();
    }
    public function vehicleDetail()
{
    return $this->hasOne(VehicleDetail::class);
}
public function scopeAvailable($query)
{
    return $query
    ->where('is_sold', false)
    ->where('status', ArticleStatus::AVAILABLE);
}
}