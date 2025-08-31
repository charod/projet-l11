<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

use Illuminate\Support\Facades\File;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       
        $json = File::get(database_path('data/categories.json'));

      
        $data = json_decode($json, true);

      
        if (isset($data['categories'])) {
            // Insérer les catégories dans la base de données
            foreach ($data['categories'] as $categoryName) {
                Category::create([
                    'name' => $categoryName, // Nom de la catégorie
                ]);
            }
        } else {
            $this->command->error("La clé 'categories' est manquante dans le fichier JSON.");
        }
    }
}