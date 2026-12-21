<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongans', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('perusahaan');
            $table->string('lokasi');
            $table->string('gaji')->nullable();
            $table->string('pendidikan');
            $table->string('jenis_pekerjaan'); // Full Time, Part Time, Freelance, Magang
            $table->text('deskripsi')->nullable();
            $table->date('batas_lamaran')->nullable();
            $table->string('status')->default('aktif'); // aktif atau ditutup
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongans');
    }
};