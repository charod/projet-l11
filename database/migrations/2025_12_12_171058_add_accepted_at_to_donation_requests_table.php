<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::table('donation_reservations_requests', function (Blueprint $table) {
            // Ajout de la colonne 'accepted_at' comme TIMESTAMP nullable
            // Elle sera remplie au moment où la demande passe de 'pending' à 'accepted'.
            $table->timestamp('accepted_at')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donation_reservations_requests', function (Blueprint $table) {
            $table->dropColumn('accepted_at');
        });
    }
};
