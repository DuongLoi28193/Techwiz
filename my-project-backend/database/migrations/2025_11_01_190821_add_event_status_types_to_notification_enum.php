<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE notifications MODIFY COLUMN type 
            ENUM(
                'event_reminder',
                'registration_confirm',
                'event_update',
                'system_announcement',
                'event_pending',
                'event_approved',
                'event_rejected',
                'event_pending_update'
            ) NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        DB::statement("
        UPDATE notifications
        SET type = 'event_update'
        WHERE type NOT IN ('event_reminder', 'registration_confirm', 'event_update', 'system_announcement')
    ");

        DB::statement("
        ALTER TABLE notifications MODIFY COLUMN type 
        ENUM('event_reminder', 'registration_confirm', 'event_update', 'system_announcement') NOT NULL
    ");
    }
};
