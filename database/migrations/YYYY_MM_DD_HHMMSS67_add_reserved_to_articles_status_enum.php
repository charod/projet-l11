<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Ajoute 'reserved' à l'enum existant
        DB::statement("ALTER TABLE articles 
            MODIFY COLUMN status ENUM(
                'available',
                'pending_payment',
                'sold',
                'shipped',
                'delivered',
                'canceled',
                'reserved'
            ) NOT NULL DEFAULT 'available'");
    }

    public function down()
    {
        // Sécurité : on remet les articles en 'available' avant de supprimer 'reserved'
        DB::statement("UPDATE articles SET status = 'available' WHERE status = 'reserved'");
        
        DB::statement("ALTER TABLE articles 
            MODIFY COLUMN status ENUM(
                'available',
                'pending_payment',
                'sold',
                'shipped',
                'delivered',
                'canceled'
            ) NOT NULL DEFAULT 'available'");
    }
};