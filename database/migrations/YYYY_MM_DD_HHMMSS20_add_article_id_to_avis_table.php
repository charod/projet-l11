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
        Schema::table('avis', function (Blueprint $table) {
            $table->foreignId('article_id')
                  ->constrained('articles')
                  ->onDelete('cascade')
                  ->after('user_id');
        });
    }

    public function down()
    {
        Schema::table('avis', function (Blueprint $table) {
            $table->dropForeign(['article_id']);
            $table->dropColumn('article_id');
        });
    }
};
