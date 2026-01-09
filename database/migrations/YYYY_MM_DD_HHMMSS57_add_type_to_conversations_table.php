<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
     public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            // Ajoute la colonne 'type' de type string après 'echange_id'
            // Elle est nullable initialement pour ne pas bloquer l'ajout de la colonne
            // si des lignes existantes n'ont pas encore de type.
            $table->string('type')->after('echange_id')->nullable();
        });

        // Maintenant, mettons à jour les types pour les conversations existantes
        // Cela doit être fait après l'ajout de la colonne.
        DB::table('conversations')->whereNotNull('article_id')->update(['type' => 'article']);
        DB::table('conversations')->whereNotNull('echange_id')->update(['type' => 'exchange']);

        // Une fois que les types sont définis pour toutes les conversations existantes,
        // nous pouvons rendre la colonne non-nullable si vous le souhaitez.
        // C'est une bonne pratique si chaque conversation doit impérativement avoir un type.
        // Assurez-vous d'abord que toutes vos conversations existantes ont bien un article_id ou echange_id
        // pour éviter des erreurs.
        Schema::table('conversations', function (Blueprint $table) {
            $table->string('type')->nullable(false)->change(); // Rendre la colonne non-nullable
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
