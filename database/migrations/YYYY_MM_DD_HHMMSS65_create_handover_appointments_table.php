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
        Schema::create('handover_appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipping_id')->constrained()->onDelete('cascade');
            $table->dateTime('appointment_at'); 
             $table->enum('status', ['proposed', 'accepted', 'rejected', 'cancelled']);
            $table->enum('proposed_by', ['seller', 'buyer']);
$table->text('rejection_reason')->nullable();
 $table->index('shipping_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('handover_appointments');
    }
};
