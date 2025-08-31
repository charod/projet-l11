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
       Schema::table('shippings', function (Blueprint $table) {
        $table->string('tracking_number')->nullable()->after('status');
        $table->text('label_url')->nullable()->after('tracking_number');
        $table->text('shipping_address')->nullable()->after('label_url');
        $table->string('shipping_postal_code')->nullable()->after('shipping_address');
        $table->string('shipping_city')->nullable()->after('shipping_postal_code');
        $table->string('shipping_country', 2)->nullable()->after('shipping_city');
        $table->string('carrier_service')->nullable()->after('provider');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
    }
};
