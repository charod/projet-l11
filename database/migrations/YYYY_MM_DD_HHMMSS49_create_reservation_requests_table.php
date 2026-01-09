<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\ReservationRequestStatus; // Importer l'enum

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservation_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('echange_id')->constrained('echanges')->onDelete('cascade'); // L'article concerné
            $table->foreignId('requester_id')->constrained('users')->onDelete('cascade'); // L'utilisateur qui fait la demande
            $table->text('message')->nullable(); // Message accompagnant la demande
            $table->string('status')->default(ReservationRequestStatus::PENDING->value); // pending, accepted, rejected, canceled
            $table->timestamps();

            $table->unique(['echange_id', 'requester_id'], 'unique_pending_reservation_request'); // Un seul utilisateur peut avoir une demande en attente pour un article donné
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservation_requests');
    }
};