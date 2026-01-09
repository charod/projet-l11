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
        Schema::create('shipping_labels', function (Blueprint $table) {
          $table->id();
            $table->foreignId('order_id')->constrained()->unique(); // Une seule étiquette par commande
            $table->string('carrier_name');        // Ex: 'Mondial Relay'
            $table->string('tracking_number')->nullable();
            $table->string('label_url')->nullable();
            $table->unsignedInteger('cost_in_cents'); // Coût réel de l'étiquette (en centimes)
            
            // Statuts de l'étiquette
            $table->boolean('is_generated')->default(false);
            $table->boolean('is_used')->default(false);            // True si scannée/déposée par le vendeur
            $table->boolean('is_refund_processed')->default(false); // True si le coût a été remboursé à l'acheteur
            
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_labels');
    }
};
