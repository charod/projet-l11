<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPremium extends Model
{
    protected $table = 'user_premium';

    protected $casts = [
       'is_featured'=> 'boolean',
       'featured_until' => 'datetime',
       'is_urgent' => 'boolean',
       'urgent_until' => 'datetime',
    ];
  protected $fillable = [
        'user_id',
        'is_featured',
        'featured_until',
        'is_urgent',
        'urgent_until',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
