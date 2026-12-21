<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_pelatihans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelamar_id')
                ->constrained('pelamars')
                ->cascadeOnDelete();
            $table->foreignId('pelatihan_id')
                ->constrained('pelatihans')
                ->cascadeOnDelete();
            $table->text('motivasi')->nullable();
            $table->string('status', 30)->default('terdaftar'); // terdaftar, diterima, selesai, batal
            $table->timestamps();

            $table->unique(['pelamar_id', 'pelatihan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_pelatihans');
    }
};