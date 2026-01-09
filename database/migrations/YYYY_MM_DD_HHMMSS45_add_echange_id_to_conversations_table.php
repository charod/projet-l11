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
         Schema::table('conversations', function (Blueprint $table) {
        $table->unsignedBigInteger('echange_id')->nullable()->after('article_id');
        $table->foreign('echange_id')->references('id')->on('echanges')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
        $table->dropForeign(['echange_id']);
        $table->dropColumn('echange_id');
        });
    }
};
