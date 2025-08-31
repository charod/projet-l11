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
    {Schema::create('offers', function (Blueprint $table) {
    $table->id();
    $table->timestamps();

    $table->foreignId('user_id')
          ->constrained()
          ->onDelete('cascade');

    $table->foreignId('article_id')
          ->nullable()
          ->constrained()
          ->onDelete('cascade');

    $table->foreignId('echange_id')
          ->nullable()
          ->constrained()
          ->onDelete('cascade');

    $table->decimal('amount', 10, 2)->default(0.00);
    $table->text('message')->nullable();

    $table->boolean('is_accepted')->default(false);
    $table->boolean('is_rejected')->default(false);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
