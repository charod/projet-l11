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
      Schema::create('favorites', function (Blueprint $table) {  // Pas d'espace après 'favorites'
      $table->id();
      $table->string('message')->nullable();
      $table->foreignId('user_id')->constrained()->onDelete('cascade');
      $table->foreignId('article_id')->nullable()->constrained()->onDelete('cascade');
      $table->foreignId('echange_id')->nullable()->constrained()->onDelete('cascade'); // Ajout de la clé étrangère echange_id
      $table->timestamps();
      $table->unique(['user_id', 'article_id']);
      $table->unique(['user_id', 'echange_id']); // Ajout de l'unicité pour user_id et echange_id
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
      Schema::dropIfExists('favorites');
    }
};
