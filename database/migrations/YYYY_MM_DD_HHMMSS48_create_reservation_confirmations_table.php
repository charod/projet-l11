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
       Schema::create('reservation_confirmations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offre_echange_id')->constrained('offre_echanges')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // La personne qui a confirmé
            $table->timestamp('confirmed_at');
            $table->timestamps();

            $table->unique(['offre_echange_id', 'user_id']); // Un utilisateur ne peut confirmer qu'une fois par offre
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservation_confirmations');
    }
};
