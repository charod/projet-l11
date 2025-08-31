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
            $table->unsignedBigInteger('winner_id')->nullable()->after('seller_id');
            
            // Add a foreign key constraint to link to the users table
            $table->foreign('winner_id')->references('id')->on('users')->onDelete('set null');
        });
    }
    /**
     * Reverse the migrations.
     */
     public function down(): void
    {
        Schema::table('disputes', function (Blueprint $table) {
            // Drop the foreign key constraint first
            $table->dropForeign(['winner_id']);
            
            // Then drop the column
            $table->dropColumn('winner_id');
        });
    }
};
