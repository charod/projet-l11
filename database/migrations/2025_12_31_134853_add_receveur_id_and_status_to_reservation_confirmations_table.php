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
        Schema::table('reservation_confirmations', function (Blueprint $table) {
        $table->foreignId('receveur_id')->nullable()->after('user_id')->constrained('users')->onDelete('set null');
        $table->enum('status', ['pending', 'confirmed'])->default('confirmed')->after('confirmed_at');
        $table->index(['offre_echange_id', 'user_id']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservation_confirmations', function (Blueprint $table) {
    $table->dropForeign(['receveur_id']);
        $table->dropColumn(['receveur_id', 'status']);
    });
    }
};
