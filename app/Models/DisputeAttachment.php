<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisputeAttachment extends Model
{
    protected $fillable = [
        'dispute_message_id',
        'path',
        'filename',
        'mime_type',
        'size',
    ];

    public function disputeMessage()
    {
        return $this->belongsTo(DisputeMessage::class);
    }
    public function getUrlAttribute()
    {
        return asset('storage/' . $this->path);
    }
}
