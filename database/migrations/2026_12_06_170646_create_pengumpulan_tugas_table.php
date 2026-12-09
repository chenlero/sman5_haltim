<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumpulan_tugas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tugas_id');
            $table->unsignedBigInteger('siswa_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('catatan_jawaban')->nullable();
            $table->string('link_atau_file')->nullable();
            $table->string('status', 30)->default('Dikumpulkan');
            $table->timestamp('dikumpulkan_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumpulan_tugas');
    }
};