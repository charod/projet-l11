<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = [
        'url',
        'article_id',
        'echange_id',
        'donation_id',
    ];
    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
    public function echange()
    {
        return $this->belongsTo(Echange::class, 'echange_id');
    }
    public function donation()
    {
        return $this->belongsTo(Donation::class, 'donation_id');
    }
public function getUrlAttribute($value)
    {
        if (!$value) {
            return asset('images/default-photo.png'); // Cas 1 : La colonne est vide
        }

        // Cas 2 : La colonne contient déjà une URL complète (ancienne méthode pour Echanges)
        if (Str::startsWith($value, 'http')) {
            return $value; 
        }

        // Cas 3 : La colonne contient un chemin relatif (nouvelle méthode pour Articles)
        if (Storage::disk('public')->exists($value)) {
            return Storage::url($value);
        }

        // Cas 4 : Le chemin est invalide ou le fichier n'existe pas
        return asset('images/default-photo.png');
    }
}
