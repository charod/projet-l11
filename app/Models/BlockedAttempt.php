<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlockedAttempt extends Model
{
    protected $fillable = ['user_id', 'detected_phrase', 'attempted_title', 'attempted_description'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    

}
