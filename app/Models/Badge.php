<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Badge extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon_url',
    ];
   public function users(): BelongsToMany
{
    // Specify the correct pivot table name 'user_badges'
    return $this->belongsToMany(User::class, 'user_badges');
}
}
