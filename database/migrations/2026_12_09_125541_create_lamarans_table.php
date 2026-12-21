<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lamarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelamar_id')
                ->constrained('pelamars')
                ->cascadeOnDelete();
            $table->foreignId('lowongan_id')
                ->constrained('lowongans')
                ->cascadeOnDelete();
            $table->text('pesan_lamaran')->nullable();
            $table->string('file_cv')->nullable();
            $table->string('status', 30)->default('dikirim'); // dikirim, diproses, diterima, ditolak
            $table->text('catatan_perusahaan')->nullable();
            $table->timestamps();

            $table->unique(['pelamar_id', 'lowongan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lamarans');
    }
};