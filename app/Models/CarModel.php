<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarModel extends Model
{
    protected $table = 'models';
    protected $fillable = ['name', 'make_id'];

    public function make()
    {
        return $this->belongsTo(Make::class);
    }

    public function vehicles()
    {
        return $this->hasMany(VehicleDetail::class);
    }
}
