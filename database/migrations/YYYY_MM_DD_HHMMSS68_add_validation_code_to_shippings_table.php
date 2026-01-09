<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('shippings', function (Blueprint $table) {
           $table->string('validation_code', 12)->nullable()->after('status');
        });
        DB::table('shippings')
            ->where('provider', 'main_propre')
            ->whereNull('validation_code')
            ->update([
                'validation_code' => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(8))
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shippings', function (Blueprint $table) {
            $table->dropColumn('validation_code');
        });
    }
};

