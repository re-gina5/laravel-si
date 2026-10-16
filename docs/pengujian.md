# Dokumentasi Pengujian Laravel SI

Nama:
NIM:
Kelas:
Tanggal Pengujian:

## A. Tujuan

Pengujian dilakukan untuk memeriksa relasi data, pencarian,
pagination, CRUD mahasiswa, validasi, CSRF, halaman error,
serta logging aplikasi.

## B. Pengujian Fitur

Isi hasil aktual sesuai pengujian yang dilakukan.
Ubah status menjadi PASS atau FAIL setelah diuji.

| No. | Skenario | Input/Tindakan | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|---|
| 1 | Daftar mahasiswa | Buka /mahasiswa | Daftar mahasiswa dan program studi tampil | Belum diisi | Belum diuji |
| 2 | Pencarian nama | Masukkan nama yang tersedia | Mahasiswa yang sesuai tampil | Belum diisi | Belum diuji |
| 3 | Pencarian NIM | Masukkan NIM yang tersedia | Mahasiswa yang sesuai tampil | Belum diisi | Belum diuji |
| 4 | Pagination | Klik halaman berikutnya | Data halaman berikutnya tampil | Belum diisi | Belum diuji |
| 5 | Detail mahasiswa | Klik Detail | Program studi, mata kuliah, semester, dan tahun akademik tampil | Belum diisi | Belum diuji |
| 6 | Program studi kosong | Kirim form tanpa program studi | Validasi menolak input | Belum diisi | Belum diuji |
| 7 | NIM kosong | Kirim form tanpa NIM | Pesan NIM wajib diisi muncul | Belum diisi | Belum diuji |
| 8 | NIM duplikat | Gunakan NIM yang sudah tersedia | Pesan NIM sudah digunakan muncul | Belum diisi | Belum diuji |
| 9 | Email salah | Gunakan bukan-email | Pesan format email tidak valid muncul | Belum diisi | Belum diuji |
| 10 | Email duplikat | Gunakan email mahasiswa lain | Pesan email sudah digunakan muncul | Belum diisi | Belum diuji |
| 11 | Angkatan tidak valid | Gunakan 1999 | Validasi menolak angkatan | Belum diisi | Belum diuji |
| 12 | Tambah valid | Isi seluruh data dengan benar | Data tersimpan dan pesan sukses muncul | Belum diisi | Belum diuji |
| 13 | Edit valid | Ubah nama mahasiswa contoh | Data berubah dan pesan sukses muncul | Belum diisi | Belum diuji |
| 14 | NIM dan email tetap | Edit tanpa mengganti NIM dan email sendiri | Update berhasil | Belum diisi | Belum diuji |
| 15 | Hapus | Hapus mahasiswa contoh | Data terhapus dan pesan sukses muncul | Belum diisi | Belum diuji |
| 16 | CSRF | Hapus sementara @csrf lalu kirim form | Respons 419 muncul | Belum diisi | Belum diuji |
| 17 | Data tidak ditemukan | Buka ID mahasiswa yang tidak ada | Halaman 404 muncul | Belum diisi | Belum diuji |
| 18 | Logging | Lakukan tambah, edit, dan hapus | Aktivitas tercatat beserta ID mahasiswa | Belum diisi | Belum diuji |

## C. Perbandingan Query

Jumlah mahasiswa yang diuji: 10.

Jumlah query tanpa eager loading:
[Isi hasil aktual]

Jumlah query dengan eager loading:
[Isi hasil aktual]

Penjelasan:
Tanpa eager loading, akses relasi program studi pada setiap
mahasiswa dapat menambah query terpisah. Dengan eager loading,
data program studi diambil bersama melalui query relasi,
sehingga tidak perlu mengambilnya satu per satu.

## D. Penjelasan Relasi

1. User dan Profile menggunakan one-to-one karena satu akun
   memiliki satu profil tambahan. Kolom user_id pada profiles
   dibuat unik untuk membatasi satu profil per user.

2. ProgramStudi dan Mahasiswa menggunakan one-to-many karena
   satu program studi memiliki banyak mahasiswa, sedangkan
   setiap mahasiswa terhubung ke satu program studi.

3. Mahasiswa dan MataKuliah menggunakan many-to-many karena
   mahasiswa dapat mengambil banyak mata kuliah dan satu
   mata kuliah dapat diambil banyak mahasiswa.

4. Tabel mahasiswa_mata_kuliah menyimpan pasangan mahasiswa
   dan mata kuliah beserta semester dan tahun akademiknya.

## E. Penjelasan Validasi dan Keamanan

1. Form Request memisahkan aturan validasi dari controller.

2. Rule unique mencegah penggunaan NIM dan email yang sama.
   Pada update, ignore digunakan agar data mahasiswa yang
   sedang diedit tidak dianggap duplikat.

3. Rule exists memastikan program studi yang dikirim
   benar-benar tersedia pada database.

4. old() mempertahankan input ketika validasi gagal.

5. @csrf menyertakan token yang diperiksa oleh Laravel
   untuk membantu melindungi form dari request palsu.

6. Flash message memberikan informasi setelah operasi
   tambah, edit, atau hapus berhasil.

7. Logging mencatat aktivitas dan ID mahasiswa tanpa
   mencatat password, token, atau seluruh isi request.

## F. Kesimpulan Pengujian

[Isi sesuai hasil pengujian. Jelaskan fitur yang berhasil
dan kendala yang masih ditemukan.]