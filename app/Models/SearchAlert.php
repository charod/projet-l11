<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchAlert extends Model
{
    protected $fillable = [
        'user_id',
        'search_query',
        'notified',
        'notified_at',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
