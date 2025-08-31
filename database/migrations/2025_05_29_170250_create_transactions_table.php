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
        Schema::create('transactions', function (Blueprint $table) {
    $table->id();
    $table->string('payment_intent_id');
    $table->foreignId('article_id')->constrained();
    $table->foreignId('offer_id')->nullable()->constrained();
    $table->foreignId('buyer_id')->constrained('users');
    $table->foreignId('seller_id')->constrained('users');
    $table->decimal('amount', 10, 2);
    $table->string('validation_code');
    $table->string('transfer_id')->nullable();
    $table->decimal('transfer_amount', 10, 2)->nullable();
    $table->string('status')->default('pending'); // pending, paid, completed
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
