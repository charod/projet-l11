<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReceiverIdToOffersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('offers', function (Blueprint $table) {
            // Ajoute la colonne 'receiver_id'
            // C'est un entier non signé (pour les IDs) et peut être nul si une offre n'a pas de destinataire explicite
            // (bien que dans votre cas, il devrait toujours y en avoir un).
            // foreignId() crée la colonne et la contrainte de clé étrangère vers la table 'users'.
            $table->foreignId('receiver_id')->nullable()->constrained('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('offers', function (Blueprint $table) {
            // Supprime la contrainte de clé étrangère d'abord
            $table->dropConstrainedForeignId('receiver_id');
            // Puis supprime la colonne
            $table->dropColumn('receiver_id');
        });
    }
}