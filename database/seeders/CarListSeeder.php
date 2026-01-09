<?php

namespace Database\Seeders;

use App\Models\Make;
use App\Models\CarModel; // <-- Changé de Model à CarModel
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CarListSeeder extends Seeder
{
   
    public function run(): void
    {
     
        $jsonPath = database_path('data/car-list.json');
        
        if (!File::exists($jsonPath)) {
            $this->command->error("Fichier JSON introuvable à l'emplacement : " . $jsonPath);
            return;
        }

        $json = File::get($jsonPath);
        $brandsData = json_decode($json, true);

        if (empty($brandsData)) {
            $this->command->error("Le fichier JSON est vide ou mal formaté.");
            return;
        }
        
  
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        CarModel::truncate();
        Make::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->command->info("Début de l'importation des marques et modèles...");

        foreach ($brandsData as $brandEntry) {
            $brandName = $brandEntry['brand'];

            // 1. Insertion de la Marque
            $make = Make::create([
                'name' => $brandName,
            ]);
            
            $modelsToInsert = [];
            
            // 2. Préparation des Modèles
            foreach ($brandEntry['models'] as $modelName) {
                $modelsToInsert[] = [
                    'make_id' => $make->id,
                    'name' => $modelName,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            // 3. Insertion groupée des modèles (utiliser DB::table si vous ne voulez pas créer de Model::insert)
            if (!empty($modelsToInsert)) {
                 DB::table('models')->insert($modelsToInsert); // Utiliser DB::table('models') ou le nouveau modèle CarModel::insert
            }
            $this->command->info("-> Marque '{$brandName}' insérée avec " . count($modelsToInsert) . " modèles.");
        }
        $this->command->info("Importation terminée !");
    }
}