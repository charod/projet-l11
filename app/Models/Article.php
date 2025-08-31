<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

   
    protected $fillable = [
        'name',
        'description',
        'price',
        'user_id',
        'category_id',
        'city_id',
       
    ];

    // Relation avec l'utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relation avec la catégorie
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relation avec la ville
    public function city()
    {
        return $this->belongsTo(City::class);
    }
    public function photos()
    {
        return $this->hasMany(Photo::class, 'article_id');
    }
    
}