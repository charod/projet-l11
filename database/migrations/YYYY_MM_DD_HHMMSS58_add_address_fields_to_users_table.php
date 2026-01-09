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
        Schema::table('users', function (Blueprint $table) {
            $table->string('address_line1')->nullable()->after('email');
            $table->string('address_line2')->nullable()->after('address_line1');
            $table->string('city_name')->nullable()->after('address_line2');
            $table->string('postal_code')->nullable()->after('city_name');
           $table->string('country_code', 2)->default('FR')->after('postal_code'); // Code pays (ex: FR)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['adress_line1', 'adress_line2', 'city_name', 'postal_code', 'country_code']);
        });
    }
};
