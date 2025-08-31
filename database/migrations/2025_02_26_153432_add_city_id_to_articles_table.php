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
{
    Schema::table('articles', function (Blueprint $table) {
        $table->foreignId('city_id')->constrained()->onDelete('cascade'); // Clé étrangère vers cities
    });
}

public function down()
{
    Schema::table('articles', function (Blueprint $table) {
        $table->dropForeign(['city_id']); // Supprime la clé étrangère
        $table->dropColumn('city_id'); // Supprime la colonne city_id
    });
    }
};
