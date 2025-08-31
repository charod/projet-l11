<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;
use Illuminate\Support\Facades\File; 


class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('data/france.json'));        // Chemin vers le fichier JSON
        
        // Décoder le JSON en tableau
        $cities = json_decode($json, true);
        foreach ($cities as $city) {
            City::create([
                'insee_code' => $city['Code_commune_INSEE'], // Code INSEE
                'name' => $city['Nom_commune'], // Nom de la commune
                'postal_code' => $city['Code_postal'], // Code postal
                'gps_coordinates' => $city['coordonnees_gps'], // Coordonnées GPS
            ]);
        }
    }
}