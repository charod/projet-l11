<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'image_path',
        'link',
        'type',
        'bg_color',
        'is_active',
        'expires_at',
        'plan', // Nouveau champ pour stocker le type d'abonnement
    ];
protected $casts = [
    'is_active' => 'boolean',   
    'expires_at' => 'datetime',
];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
   public function getIsLiveAttribute()
{
    return $this->is_active && ($this->expires_at === null || $this->expires_at->isFuture());
}
public function scopeActive($query)
{
    return $query->where('is_active', true)
                 ->where(function($q) {
                     $q->whereNull('expires_at')
                       ->orWhere('expires_at', '>', now());
                 });
}
}
