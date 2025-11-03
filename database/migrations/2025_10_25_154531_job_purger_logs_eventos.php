<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("SET GLOBAL event_scheduler = ON;");

        DB::unprepared("
            CREATE EVENT IF NOT EXISTS ev_purge_logs_eventos
            ON SCHEDULE EVERY 1 DAY
            STARTS CURRENT_TIMESTAMP + INTERVAL 1 DAY
            DO
            BEGIN
                DELETE FROM logs_eventos
                WHERE fecha < NOW() - INTERVAL 30 DAY;
            END;
        ");
    }

    public function down(): void
    {
        DB::unprepared('DROP EVENT IF EXISTS ev_purge_logs_eventos;');
    }
};
