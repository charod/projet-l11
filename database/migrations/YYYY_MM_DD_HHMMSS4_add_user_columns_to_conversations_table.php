<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserColumnsToConversationsTable extends Migration
{
    public function up()
    {
        Schema::table('conversations', function (Blueprint $table) {
            if (!Schema::hasColumn('conversations', 'user_one_id')) {
                $table->unsignedBigInteger('user_one_id');
                $table->foreign('user_one_id')->references('id')->on('users')->onDelete('cascade');
            }

            if (!Schema::hasColumn('conversations', 'user_two_id')) {
                $table->unsignedBigInteger('user_two_id');
                $table->foreign('user_two_id')->references('id')->on('users')->onDelete('cascade');
            }
        });
    }

    public function down()
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropForeign(['user_one_id']);
            $table->dropForeign(['user_two_id']);
            $table->dropColumn(['user_one_id', 'user_two_id']);
        });
    }
}