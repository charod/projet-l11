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
        Schema::table('disputes', function (Blueprint $table) {
     $table->string('return_label_path')->nullable(); // Bordereau envoyé par le vendeur
        $table->string('return_tracking_number')->nullable(); // Saisi par l'acheteur
        $table->timestamp('return_shipped_at')->nullable();
        $table->timestamp('return_received_at')->nullable();
        $table->string('waiting_for_return_label')->nullable(); // Statut pour indiquer que le vendeur doit fournir un bordereau de retour
        $table->string('waiting_for_return_shipping')->nullable(); // Statut pour indiquer
        $table->string('return_in_transit')->nullable(); // Statut pour indiquer que le colis de retour est en transit
        // Nouveaux statuts possibles : 'waiting_for_return_label', 'waiting_for_return_shipping', 'return_in_transit'
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('disputes', function (Blueprint $table) {
            //
        });
    }
};
