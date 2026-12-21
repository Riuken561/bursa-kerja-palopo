<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelamars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('nama_lengkap');
            $table->string('nik', 20)->nullable()->unique();
            $table->string('email')->unique();
            $table->string('no_hp', 20);
            $table->string('jenis_kelamin', 20); // Laki-laki atau Perempuan
            $table->date('tanggal_lahir')->nullable();
            $table->string('kecamatan', 100); // 9 kecamatan di Kota Palopo
            $table->text('alamat')->nullable();
            $table->string('pendidikan_terakhir', 100);
            $table->text('keahlian')->nullable();
            $table->string('status', 30)->default('mencari_kerja'); // mencari_kerja atau sudah_bekerja
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelamars');
    }
};