<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    protected $fillable = [
        'author_id',
        'user_id',
        'transaction_id',
        'note',
        'comment',
        'article_id', 
        'echange_id',
    ];

    // Relation avec l'auteur de l'avis
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // Relation avec l'utilisateur évalué
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relation avec la transaction (si applicable)
    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }
    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
    public function echange()
    {
        return $this->belongsTo(Echange::class, 'echange_id');
    }
}
