<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelatihans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_pekerjaan_id')
                ->nullable()
                ->constrained('kategori_pekerjaans')
                ->nullOnDelete();
            $table->string('nama_pelatihan');
            $table->string('penyelenggara');
            $table->string('lokasi');
            $table->string('metode'); // Tatap Muka, Online, Hybrid
            $table->string('biaya')->nullable(); // Contoh: Gratis atau Rp150.000
            $table->unsignedInteger('kuota')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('status')->default('dibuka'); // dibuka atau ditutup
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelatihans');
    }
};