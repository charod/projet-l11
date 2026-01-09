<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'user_id',
        'article_id',
        'echange_id',
        'reason',
        'description',
        'status',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
    public function echange()
    {
        return $this->belongsTo(Echange::class, 'echange_id');
    }
     public const STATUS_PENDING = 'pending';
    public const STATUS_IN_REVIEW = 'in_review';
    public const STATUS_RESOLVED = 'resolved';
    public const STATUS_DISMISSED = 'dismissed'; // Si le signalement est jugé non pertinent
    public const STATUS_ACTION_TAKEN = 'action_taken'; // Si une action a été prise (ex: suppression article)
}
