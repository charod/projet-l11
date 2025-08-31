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
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaction_id')->nullable(); // Référence à la transaction
            $table->decimal('amount', 10, 2); // Montant de la commission
            $table->enum('type', ['credit', 'debit']); // Crédit = commission perçue, Débit = remboursement/annulation
            $table->text('note')->nullable(); // Optionnel : infos sur l'opération
            $table->timestamps();

            $table->foreign('transaction_id')->references('id')->on('transactions')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commissions');
    }
};
