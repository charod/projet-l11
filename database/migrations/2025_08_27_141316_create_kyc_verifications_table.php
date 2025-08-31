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
        Schema::create('kyc_verifications', function (Blueprint $table) {
            $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('document_type')->comment('Type de document (e.g., CNI, passeport)');
        $table->string('document_front_path')->nullable();
        $table->string('document_back_path')->nullable();
        $table->string('selfie_with_document_path')->nullable();
        $table->string('status')->default('pending')->comment('pending, in_review, verified, rejected');
        $table->text('rejection_reason')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kyc_verifications');
    }
};
