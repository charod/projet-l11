<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offers', function (Blueprint $colonne) {
           $colonne->timestamp('expired_at')->nullable()->after('expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('offers', function (Blueprint $colonne) {
            $colonne->dropColumn('expired_at');
        });
    }
};