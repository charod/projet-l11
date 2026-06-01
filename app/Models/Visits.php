<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visits extends Model
{
    protected $table = 'visits';

    protected $fillable = [
        'ip_adress',
        'page_url',
    ];
}
