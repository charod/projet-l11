<?php
// database/migrations/YYYY_MM_DD_HHMMSS_add_conversation_id_to_offers_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddConversationIdToOffersTable extends Migration
{
    public function up()
{
    Schema::create('conversation_user', function (Blueprint $table) {
        $table->foreignId('conversation_id')->constrained()->onDelete('cascade');
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->timestamps();
        
        $table->primary(['conversation_id', 'user_id']);
    });
}

    public function down()
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->dropForeign(['conversation_id']);
            $table->dropColumn('conversation_id');
            
        });
    }
}