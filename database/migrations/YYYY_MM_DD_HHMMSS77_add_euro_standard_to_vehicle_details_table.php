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
        Schema::table('vehicle_details', function (Blueprint $table) {
            $table->enum('euro_standard', [
                'EURO_1', 
                'EURO_2', 
                'EURO_3', 
                'EURO_4', 
                'EURO_5', 
                'EURO_6',
                'EURO_7',
            ])
            // Assurez-vous d'utiliser ->nullable() si vous en avez besoin
            ->nullable() 
            ->after('fuel_type');
        }); // <-- CORRECTION ICI : Ajout du ');'

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_details', function (Blueprint $table) {
            // Pour être sûr, la méthode down() doit supprimer la colonne
            $table->dropColumn('euro_standard'); 
        });
    }
};