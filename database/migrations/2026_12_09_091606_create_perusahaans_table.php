<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perusahaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('nama_perusahaan');
            $table->string('bidang_usaha');
            $table->string('nib', 50)->nullable()->unique(); // Nomor Induk Berusaha / Legalitas
            $table->string('email')->unique();
            $table->string('no_telepon', 20);
            $table->string('website')->nullable();
            $table->string('kecamatan', 100); // 9 kecamatan di Kota Palopo
            $table->text('alamat');
            $table->text('deskripsi')->nullable();
            $table->string('status_verifikasi', 30)->default('menunggu'); // menunggu, terverifikasi, ditolak
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perusahaans');
    }
};