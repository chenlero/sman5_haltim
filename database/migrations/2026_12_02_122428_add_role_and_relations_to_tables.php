<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'guru', 'siswa', 'orang_tua'])->default('siswa')->after('email');
        });

        Schema::table('gurus', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
        });

        Schema::table('siswas', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('siswas', fn(Blueprint $table) => $table->dropConstrainedForeignId('user_id'));
        Schema::table('gurus', fn(Blueprint $table) => $table->dropConstrainedForeignId('user_id'));
        Schema::table('users', fn(Blueprint $table) => $table->dropColumn('role'));
    }
};