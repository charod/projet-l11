<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehicle_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained()->onDelete('cascade'); // Lien vers l'article
            
            // Liens vers les tables de référence
            $table->foreignId('make_id')->constrained()->onDelete('restrict');
            $table->foreignId('model_id')->constrained()->onDelete('restrict');

            // Champs spécifiques à l'automobile
            $table->year('year');
            $table->unsignedInteger('km')->default(0);
            $table->string('fuel_type', 50); // essence, diesel, electrique, hybride
            $table->string('transmission', 50); // manuelle, automatique
            $table->string('color', 50)->nullable();
            $table->string('license_plate', 15)->nullable(); // Plaque (optionnel)
    
            $table->string('vin', 17)->nullable();

             // Numéro d'identification du véhicule (optionnel)
            $table->timestamps();
            
            $table->unique('article_id'); // Un article ne peut avoir qu'un seul détail de véhicule
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_details');
    }
};
