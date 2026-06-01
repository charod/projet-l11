<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::statement('ALTER TABLE reservation_requests DROP INDEX unique_pending_reservation_request');

        DB::statement('CREATE INDEX reservation_requests_echange_requester_status_index 
            ON reservation_requests (echange_id, requester_id, status)');

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

 public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::statement('DROP INDEX reservation_requests_echange_requester_status_index ON reservation_requests');

        DB::statement('CREATE UNIQUE INDEX unique_pending_reservation_request 
            ON reservation_requests (echange_id, requester_id)');

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};
