<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(file_get_contents(database_path('sql/tenant-foundation.sql')));
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE projects; DROP TABLE memberships; DROP TABLE tenants;');
    }
};
