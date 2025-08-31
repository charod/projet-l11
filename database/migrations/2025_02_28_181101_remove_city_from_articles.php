<?php

// database/migrations/xxxx_xx_xx_xxxxxx_remove_city_from_articles.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveCityFromArticles extends Migration
{
    public function up()
    {
        // Supprimer la colonne 'city' de la table 'articles'
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('city');
        });
    }

    public function down()
    {
        // Ajouter de nouveau la colonne 'city' (au cas où on voudrait annuler cette migration)
        Schema::table('articles', function (Blueprint $table) {
            $table->string('city')->nullable();
        });
    }
}
