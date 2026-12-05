<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            throw new RuntimeException('O IEP exige PostgreSQL com RLS.');
        }
        DB::unprepared(<<<'SQL'
CREATE TABLE users (
 id uuid PRIMARY KEY, name varchar(255) NOT NULL,
 email varchar(255) NOT NULL UNIQUE CHECK (email = lower(btrim(email))),
 email_verified_at timestamptz, password varchar(255) NOT NULL,
 status varchar(16) NOT NULL DEFAULT 'active' CHECK (status IN ('active','suspended')),
 remember_token varchar(100), created_at timestamptz, updated_at timestamptz
);
CREATE TABLE password_reset_tokens (email varchar(255) PRIMARY KEY, token varchar(255) NOT NULL, created_at timestamptz);
SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TABLE password_reset_tokens; DROP TABLE users;');
    }
};
