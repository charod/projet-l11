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
        Schema::create('models', function (Blueprint $table) {
            $table->id();
           $table->foreignId('make_id')->constrained()->onDelete('cascade'); // Lien vers la marque('cascade');
            $table->string('name');
            $table->timestamps();
            $table->unique(['make_id', 'name']); // Un modèle est unique pour une marque
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('models');
    }
};
