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
        Schema::table('donations', function (Blueprint $table) {
            // Qui a réservé le don ?
            $table->foreignId('reserved_by')
                  ->nullable()
                  ->after('status')
                  ->constrained('users')
                  ->onDelete('set null');

            // Date de réservation
            $table->timestamp('reserved_at')
                  ->nullable()
                  ->after('reserved_by');

            // Index pour les recherches rapides
            $table->index('reserved_by');
            $table->index('reserved_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropForeign(['reserved_by']);
            $table->dropColumn(['reserved_by', 'reserved_at']);
        });
    }
};
