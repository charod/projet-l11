<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
    public function echanges()
    {
        return $this->hasMany(Echange::class);
    }
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
