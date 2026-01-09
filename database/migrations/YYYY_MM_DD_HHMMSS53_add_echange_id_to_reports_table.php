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
        Schema::table('reports', function (Blueprint $table) {
            $table->unsignedBigInteger('article_id')->nullable()->change();
            $table->unsignedBigInteger('echange_id')->nullable()->after('article_id');
            $table->foreign('echange_id')->references('id')->on('echanges')->onDelete('cascade');
            // ajout status par defaut 'pending'
            $table->string('status')->default('pending')->after('description');

  
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign(['echange_id']);
            $table->dropColumn('echange_id');
            $table->dropColumn('status');
        });
    }
};
