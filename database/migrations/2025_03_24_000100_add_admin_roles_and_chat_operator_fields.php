<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->string('role', 32)->default('super_admin')->after('password');
        });

        Schema::table('chats', function (Blueprint $table) {
            $table->string('status', 24)->default('open')->after('user_id');
            $table->foreignId('operator_id')->nullable()->after('status')->constrained('admins')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('chats', function (Blueprint $table) {
            $table->dropConstrainedForeignId('operator_id');
            $table->dropColumn('status');
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
