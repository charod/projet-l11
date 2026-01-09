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
        $table->tinyInteger('number_of_doors')->nullable()->after('transmission');
            
            // Nombre de places assises (2, 5, 7)
            $table->tinyInteger('number_of_seats')->nullable()->after('number_of_doors');
            
            // Finition/Niveau d'équipement
            $table->string('finishing', 100)->nullable()->after('number_of_seats');
            
            // Puissance DIN (chevaux)
            $table->smallInteger('din_power')->nullable()->after('finishing');
            
            // Puissance Fiscale (CV)
            $table->tinyInteger('fiscal_power')->nullable()->after('din_power');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_details', function (Blueprint $table) {
            $table->dropColumn([
                'number_of_doors',
                'number_of_seats',
                'finishing',
                'din_power',
                'fiscal_power',
            ]);
        });
    }
};
