# Bursa Kerja Palopo (Laravel 13)

Sistem Informasi Bursa Kerja Lokal, Pemetaan Kebutuhan Tenaga Kerja, dan Pelatihan Keterampilan Berbasis Web di Kota Palopo.

## Identitas Proyek
- **Nama:** Eyan Defrik Ragentu
- **NIM:** 2404411330
- **Kelas:** GAB 5 WEB 2
- **Tema:** Analisis Pengembangan Smart City
- **Mata Kuliah:** Website Berbasis Framework (Laravel 13)
- **Institusi:** Program Studi Informatika, FTKOM Universitas Cokroaminoto Palopo

## Teknologi yang Digunakan
- PHP 8.3 & Laravel 13
- MySQL (`bursa_kerja_palopo`)
- Blade Template Engine & CSS Responsif
- Laragon (Local Development)

## Fitur Utama
1. **Panel Administrator (`/admin/login`):**
   - CRUD Lowongan Kerja, Kategori Pekerjaan, Pelatihan Keterampilan, Data Pelamar, dan Perusahaan.
   - Verifikasi Perusahaan (`menunggu`, `terverifikasi`, `ditolak` + catatan).
   - Manajemen Peserta Pelatihan (`terdaftar`, `diterima`, `selesai`, `batal`).
   - Statistik & Pemetaan Kebutuhan Tenaga Kerja pada 9 Kecamatan Kota Palopo + Cetak Laporan.
2. **Portal Perusahaan (`/perusahaan/login`):**
   - Registrasi & Login mandiri serta pemantauan status verifikasi Admin.
   - CRUD Lowongan Kerja mandiri (khusus perusahaan terverifikasi).
   - Daftar Pelamar Masuk, filter lowongan/status, unduh CV PDF, dan keputusan seleksi + catatan wawancara.
3. **Portal Pencari Kerja / Pelamar (`/pelamar/login`):**
   - Registrasi, Login, dan pembaruan profil/keahlian.
   - Pencarian & filter Lowongan Kerja (`/lowongan`) dan Pelatihan (`/pelatihan`).
   - Lamar pekerjaan dengan unggah CV PDF (maks. 2 MB), validasi batas lamaran, dan anti-duplikasi.
   - Daftar pelatihan keterampilan dengan validasi sisa kuota otomatis.
4. **Lupa & Reset Password (`/lupa-password`):**
   - Pemulihan password lintas peran menggunakan token pada tabel `password_reset_tokens`.

## Cara Instalasi Lokal
1. Clone repository ini:
   ```bash
   git clone https://github.com/Riuken561/bursa-kerja-palopo.git
   cd bursa-kerja-palopo
   ```
2. Instal dependensi:
   ```bash
   composer install
   ```
3. Salin file `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database MySQL (`DB_DATABASE=bursa_kerja_palopo`).
4. Generate application key, buat storage link, dan jalankan migrasi:
   ```bash
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --seed
   ```
5. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui `http://127.0.0.1:8000`.

## Akun Demo (Data Dummy)
| Peran | URL Login | Email | Password |
| :--- | :--- | :--- | :--- |
| Admin | `/admin/login` | `admin@bursakerjapalopo.test` | `AdminPalopo123!` |
| Perusahaan | `/perusahaan/login` | `perusahaan@gmail.com` | `123456789` |
| Pelamar | `/pelamar/login` | `pencarikerja@gmail.com` | `PelamarDemo123!` |