<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\Category;

class CategoryVisit extends Model
{
    /**
     * Le nom de la table associée au modèle.
     * Par défaut, Laravel infère le nom de la table
     * (ici, 'category_visits'), mais il est recommandé
     * de l'indiquer explicitement.
     *
     * @var string
     */
    protected $table = 'category_visits';

    /**
     * Les attributs qui peuvent être assignés en masse.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'visited_at',
    ];

    /**
     * Les attributs qui doivent être convertis en types natifs.
     *
     * @var array
     */
    protected $casts = [
        'visited_at' => 'datetime',
    ];

    /**
     * Définit la relation entre une visite et un utilisateur.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Définit la relation entre une visite et une catégorie.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}