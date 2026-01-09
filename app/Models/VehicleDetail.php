<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleDetail extends Model
{
   protected $fillable = [
        'article_id', // <-- AJOUTEZ CETTE LIGNE
        'make_id',
        'model_id',
        'year',
        'km',
        'fuel_type',
        'transmission',
        'color',
        'license_plate',
        'vin',
        'number_of_doors',
        'number_of_seats',
        'finishing',
        'din_power',
        'fiscal_power',
        'euro_standard',
        

      
    ];
    protected  $casts = [
        'euro_standard' => \App\Enums\EuroStandard::class,
    ];
    public function make()
    {
        return $this->belongsTo(Make::class);
    }

    public function model()
    {
        return $this->belongsTo(CarModel::class);
    }
    public function articles()
    {
       return $this->belongsTo(Article::class);
    }
}
