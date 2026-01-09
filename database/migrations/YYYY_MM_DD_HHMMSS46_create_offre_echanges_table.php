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
        Schema::create('offre_echanges', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->foreignId('proposeur_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('receveur_id')->constrained('users')->onDelete('cascade');

    
            $table->foreignId('echange_propose_id')->nullable()->constrained('echanges')->onDelete('set null');
         
            $table->string('description_propose_hors_bdd')->nullable();
            $table->json('photos_propose_hors_bdd')->nullable();
$table->foreignId('echange_cible_id')->nullable()->constrained('echanges')->onDelete('set null');
            // Description si l'article cible n'est pas listé
            $table->string('description_cible_hors_bdd')->nullable();
             // URL(s) d'images pour l'article cible hors BDD (si vous le permettez)
            $table->json('photos_cible_hors_bdd')->nullable();


            $table->text('message')->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected', 'cancelled', 'completed'])->default('pending');
            $table->foreignId('conversation_id')->nullable()->constrained('conversations')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offre_echanges');
    }
};
