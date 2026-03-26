<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE messages DROP CONSTRAINT IF EXISTS messages_role_check");
        DB::statement("ALTER TABLE messages ADD CONSTRAINT messages_role_check CHECK (role IN ('user', 'assistant', 'admin'))");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE messages DROP CONSTRAINT IF EXISTS messages_role_check");
        DB::statement("ALTER TABLE messages ADD CONSTRAINT messages_role_check CHECK (role IN ('user', 'assistant'))");
    }
};
