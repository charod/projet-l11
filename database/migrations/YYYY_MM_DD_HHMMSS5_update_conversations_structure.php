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
        // Supprimer les anciennes colonnes si elles existent
        if (Schema::hasColumn('conversations', 'article_id')) {
            $table->dropColumn('article_id');
        }
    });
     Schema::table('messages', function (Blueprint $table) {
        // S'assurer que conversation_id existe
        if (!Schema::hasColumn('messages', 'conversation_id')) {
            $table->foreignId('conversation_id')->constrained();
        }
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
     
    }
};
