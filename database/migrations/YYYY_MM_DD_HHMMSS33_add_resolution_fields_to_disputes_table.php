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
          $table->string('refund_payer')->nullable();
        $table->string('initial_shipping_payer')->nullable();
        $table->string('return_shipping_payer')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('disputes', function (Blueprint $table) {
           $table->dropColumn(['refund_payer', 'initial_shipping_payer', 'return_shipping_payer']);
        });
    }
};
