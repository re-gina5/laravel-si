# UTS Pemrograman Web Lanjut — Laravel SI

## Identitas
- Nama: Regina Larantura Pasae
- NIM: F1E121146
- Varian: A — Modul Dosen
- Repository: https://github.com/re-gina5/laravel-si
- Branch UTS: uts-2026-f1e121146

## Deskripsi
Pengembangan modul Dosen pada project laravel-si. Setiap dosen
berasal dari satu Program Studi dan dapat mengampu beberapa
Mata Kuliah melalui tabel pivot dosen_mata_kuliah.

## Lingkungan Pengembangan
- Laravel 13.29.0
- PHP 8.4.25
- Composer
- MySQL
- Laragon pada Windows

## Cara Menjalankan
1. Ekstrak source code atau clone repository, kemudian masuk
   ke folder project.

2. Jika menggunakan Git, pilih branch:
   ```bash
   git switch uts-2026-f1e121146
   ```

3. Pasang dependency:
   ```bash
   composer install
   ```

4. Untuk instalasi baru, salin konfigurasi contoh:
   ```powershell
   Copy-Item .env.example .env
   ```

5. Nyalakan MySQL dan buat database laravel_si.
   Sesuaikan konfigurasi .env:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=laravel_si
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Username, password, dan port disesuaikan dengan MySQL lokal.

6. Jalankan:
   ```bash
   php artisan key:generate
   php artisan config:clear
   php artisan migrate
   ```

7. Siapkan data Program Studi dan Mata Kuliah sebelum
   menambahkan dosen. Gunakan seeder project jika tersedia
   dan sudah diperiksa, atau isi data master melalui fitur
   yang tersedia pada aplikasi.

8. Jalankan server:
   ```bash
   php artisan serve
   ```

9. Buka:
   http://127.0.0.1:8000/dosen

## Migration Modul Dosen
- 2026_10_16_020000_create_dosens_table.php
- 2026_10_16_020001_create_dosen_mata_kuliah_table.php

## Relationship
- ProgramStudi hasMany Dosen.
- Dosen belongsTo ProgramStudi.
- Dosen belongsToMany MataKuliah.
- MataKuliah belongsToMany Dosen.

## Route Utama
| Method | URL | Fungsi |
|---|---|---|
| GET | /dosen | Daftar dosen |
| GET | /dosen/create | Form tambah |
| POST | /dosen | Simpan dosen |
| GET | /dosen/{dosen} | Detail dosen |
| GET | /dosen/{dosen}/edit | Form edit |
| PUT/PATCH | /dosen/{dosen} | Perbarui dosen |
| DELETE | /dosen/{dosen} | Hapus dosen |

## Fitur yang Selesai
- Menampilkan daftar dan detail dosen.
- Menambah, mengedit, dan menghapus dosen.
- Menampilkan Program Studi dan Mata Kuliah dosen.
- Mengubah pilihan mata kuliah melalui tabel pivot.
- Validasi menggunakan StoreDosenRequest dan UpdateDosenRequest.
- Pesan validasi dan flash message.
- Eager loading pada daftar dosen.
- Pagination dengan konfigurasi akhir 10 data per halaman.
- Tampilan menggunakan Bootstrap.

## Hasil Pengujian
- Tambah dosen: berhasil.
- Detail dosen: berhasil.
- Edit nama dengan NIDN dan email tetap: berhasil.
- Mengubah pilihan mata kuliah: berhasil.
- NIDN duplikat: ditolak dengan pesan validasi.
- Hapus dosen: berhasil.
- Tombol pagination: muncul saat diuji dengan 1 data per halaman.

## Bagian yang Belum Selesai Diverifikasi
- Perpindahan ke halaman kedua pagination, jika belum diuji.
- Tampilan pada ukuran layar ponsel.
- Instalasi seluruh migration pada database kosong.

## Catatan Migration
Dua migration detail mahasiswa berawalan 2099 memiliki
pemeriksaan keberadaan kolom dan method down() yang tidak
menghapus kolom. Pembatalan perubahan kolom melalui rollback
belum didukung oleh kedua migration tersebut.

## Bukti Pengujian
Screenshot disimpan pada folder screenshots/.