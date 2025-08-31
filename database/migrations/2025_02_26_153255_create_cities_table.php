<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{ Schema::create('cities', function (Blueprint $table) {
    $table->id();
    $table->string('insee_code'); 
    $table->string('name'); // Nom de la commune
    $table->integer('postal_code'); // Code postal
    $table->string('gps_coordinates')->nullable(); // Coordonnées GPS
    $table->timestamps();
});
}

public function down()
{
    Schema::dropIfExists('cities');
}
};
