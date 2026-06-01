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
        Schema::table('forbidden_keywords', function (Blueprint $table) {
            $table->unsignedBigInteger('hit_count')->default(0)->after('phrase');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forbidden_keywords', function (Blueprint $table) {
            //
        });
    }
};
