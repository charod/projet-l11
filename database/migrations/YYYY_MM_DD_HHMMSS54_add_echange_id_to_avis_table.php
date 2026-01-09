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
        Schema::table('avis', function (Blueprint $table) {
   if (Schema::hasColumn('avis', 'article_id')) {
                $table->foreignId('article_id')->nullable()->change();
            } else {
                $table->foreignId('article_id')->nullable()->constrained()->onDelete('set null');
            }
    $table->foreignId('echange_id')->nullable()->constrained('echanges')->onDelete('set null');
    if (Schema::hasColumn('avis', 'transaction_id')) {
                $table->foreignId('transaction_id')->nullable()->change();
            } else {
                $table->foreignId('transaction_id')->nullable()->constrained()->onDelete('set null');
            }
            $table->unique(['author_id', 'user_id', 'transaction_id', 'article_id', 'echange_id'], 'unique_avis_per_target');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('avis', function (Blueprint $table) {
            $table->dropUnique('unique_avis_per_target');
            $table->dropColumn('echange_id');
        });
    }
};
