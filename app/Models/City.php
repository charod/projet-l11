<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    // Accessors pour obtenir la latitude et la longitude séparées
    public function getLatitudeAttribute()
    {
        $coordinates = explode(',', $this->gps_coordinates);
        return isset($coordinates[0]) ? floatval($coordinates[0]) : null;
    }

    public function getLongitudeAttribute()
    {
        $coordinates = explode(',', $this->gps_coordinates);
        return isset($coordinates[1]) ? floatval($coordinates[1]) : null;
    }
}
