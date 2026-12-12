# Kebun Kita - Sistem Informasi Tanaman Kebun

Aplikasi web untuk mencatat dan menampilkan data tanaman kebun. Halaman publik dapat diakses siapa saja tanpa login, sedangkan pengelolaan data hanya bisa dilakukan administrator setelah login.

Dibuat untuk Ujian Akhir Semester mata kuliah Rekayasa Web.

| Keterangan | Isi |
|---|---|
| Nama | Ali Rahmadan Tuakia |
| NIM | 251011700957 |
| Kelas | 02SIFM004 |
| Program Studi | Sistem Informasi |
| Universitas | Universitas Pamulang |
| Mata Kuliah | Rekayasa Web |
| Kategori Data | Data Tanaman Kebun (digit terakhir NIM: 7) |

## Fitur

**Halaman publik (tanpa login)**

- Beranda berisi katalog tanaman, ringkasan jumlah data, dan penjelasan cara perawatan
- Pencarian berdasarkan nama tanaman atau lokasi penanaman
- Filter berdasarkan jenis tanaman
- Halaman detail untuk setiap tanaman, lengkap dengan saran tanaman sejenis

**Halaman administrator (wajib login)**

- Dashboard berisi ringkasan jumlah tanaman, jumlah lokasi, rata-rata umur, dan grafik jumlah per jenis
- Tabel data tanaman dengan DataTables: pencarian, pengurutan, dan paginasi
- Tambah, ubah, dan hapus data tanaman
- Unggah gambar tanaman, termasuk penggantian dan penghapusan file lama secara otomatis
- Validasi masukan di sisi server dengan pesan berbahasa Indonesia
- Ekspor seluruh data tanaman ke berkas PDF
- Pembatasan percobaan login (5 kali per menit) dan proteksi CSRF

## Struktur data tabel `tanaman`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_tanaman` | bigint, primary key, auto increment | ID tanaman, ditampilkan sebagai TNM-001 |
| `gambar` | varchar | Nama berkas foto di `public/uploads/tanaman` |
| `nama_tanaman` | varchar(100) | Nama tanaman |
| `jenis` | varchar(50) | Sayuran, Buah, Rempah, Tanaman Obat, atau Tanaman Hias |
| `umur` | smallint unsigned | Umur tanaman dalam satuan bulan |
| `lokasi_penanaman` | varchar(150) | Lokasi atau nomor bedeng |
| `jenis_perawatan` | varchar(100) | Jenis perawatan utama tanaman |

## Teknologi

- Laravel 13 (PHP 8.3)
- MySQL
- Bootstrap 5.3.3 dan Bootstrap Icons
- Blade Templates
- DataTables dengan jQuery
- barryvdh/laravel-dompdf untuk ekspor PDF

Seluruh aset frontend (Bootstrap, Bootstrap Icons, DataTables, jQuery, dan font Inter serta Playfair Display) disimpan di folder `public`, sehingga aplikasi tetap tampil utuh tanpa koneksi internet. Aplikasi ini tidak memakai Filament, Livewire, Jetstream, Breeze, Nova, maupun Voyager.

## Cara menjalankan di komputer lokal

Dibutuhkan Laragon atau XAMPP dengan PHP 8.3 atau lebih baru, MySQL, dan Composer.

1. Salin folder proyek ke direktori web server, misalnya `C:\laragon\www\crud_uas_251011700957`.

2. Pasang dependensi PHP:

   ```sh
   composer install
   ```

3. Siapkan berkas konfigurasi:

   ```sh
   copy .env.example .env
   php artisan key:generate
   ```

4. Buat database kosong bernama `db_uas_251011700957`, lalu sesuaikan `.env`:

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_uas_251011700957
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Jalankan migrasi dan isi data contoh:

   ```sh
   php artisan migrate --seed
   ```

6. Jalankan aplikasi:

   ```sh
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000` di peramban.

## Akun administrator

Dibuat otomatis oleh `DatabaseSeeder` dan juga ditampilkan di halaman login agar mudah diuji.

| Username | Password |
|---|---|
| `admin` | `admin123` |

## Daftar rute

| Metode | URL | Keterangan | Akses |
|---|---|---|---|
| GET | `/` | Beranda dan katalog tanaman | Publik |
| GET | `/tanaman/{id}` | Detail satu tanaman | Publik |
| GET | `/login` | Formulir login | Publik |
| POST | `/login` | Proses login | Publik |
| POST | `/admin/logout` | Proses logout | Login |
| GET | `/admin` | Dashboard | Login |
| GET | `/admin/tanaman` | Tabel data tanaman | Login |
| GET | `/admin/tanaman/create` | Formulir tambah data | Login |
| POST | `/admin/tanaman` | Simpan data baru | Login |
| GET | `/admin/tanaman/{id}/edit` | Formulir ubah data | Login |
| PUT | `/admin/tanaman/{id}` | Simpan perubahan | Login |
| DELETE | `/admin/tanaman/{id}` | Hapus data | Login |
| GET | `/admin/tanaman/export-pdf` | Unduh laporan PDF | Login |

## Pengujian

Proyek ini memiliki 32 pengujian otomatis yang mencakup autentikasi, proteksi halaman admin, operasi CRUD, validasi, unggah dan hapus gambar, halaman publik, halaman detail, serta ekspor PDF.

```sh
php artisan test
```

Pengujian memakai database SQLite di memori, jadi data asli di MySQL tidak terpengaruh.

## Struktur folder utama

```
app/Http/Controllers    AuthController, BerandaController, DashboardController, TanamanController
app/Models              Tanaman, User
database/migrations     Struktur tabel users, sessions, cache, jobs, dan tanaman
database/seeders        DatabaseSeeder (akun admin), TanamanSeeder (12 contoh tanaman)
public/uploads/tanaman  Berkas foto tanaman
public/vendor           Bootstrap Icons, DataTables, jQuery, dan font lokal
resources/views         beranda, auth, admin, errors, dan layouts
routes/web.php          Seluruh definisi rute
tests/Feature           Pengujian fungsional
```
