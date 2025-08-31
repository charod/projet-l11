<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = [
        'url',
        'article_id',
    ];
    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
    public function getUrlAttribute($value)
{
    return asset('storage/' . $value);
}

}
