<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::unprepared(file_get_contents(database_path('sql/audit-events.sql')));
    }
    public function down(): void
    {
        DB::unprepared('DROP TABLE audit_events; DROP FUNCTION iep_deny_audit_mutation();');
    }
};
