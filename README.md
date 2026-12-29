# Rapiin

Platform personal life management. Halaman modul Rapiin saat ini tersedia sebagai pratinjau antarmuka; database Supabase dan fitur simpan data belum diaktifkan.

## Status proyek

- Laravel installer: 13.11.0; framework terkunci di `composer.lock`: 13.49.0.
- PHP lokal terdeteksi: 8.4.26; Composer: 2.10.3.
- Proyek dibuat di `C:\laragon\www\rapiin`.
- Ekstensi `pdo_pgsql` sudah aktif di PHP CLI Laragon yang diperiksa.
- Kredensial Supabase tidak disimpan di repository. Isi sendiri file `.env` dari detail koneksi proyek Supabase.
- Nilai koneksi database di `.env` masih harus diisi dan diuji.

## Pratinjau halaman

Jalankan server lokal:

```powershell
php artisan serve
```

Setelah itu buka `http://127.0.0.1:8000`. Dari halaman utama pilih **Lihat pratinjau dashboard**, atau buka salah satu halaman:

- `/dashboard`
- `/keuangan`
- `/tugas`
- `/catatan`
- `/kalender`
- `/goals`
- `/habits`
- `/analytics`
- `/langganan`
- `/admin`

Konten, statistik, dan akun pada halaman adalah data contoh. Pencarian, filter halaman, navigasi mobile, dan pemberitahuan pratinjau hanya bekerja di browser; tidak ada perubahan yang disimpan ke database. Halaman Admin juga belum dilindungi autentikasi/otorisasi dan bukan untuk pengelolaan produksi.

Laravel 13 yang terpasang mensyaratkan PHP `^8.3`; PHP 8.4.26 yang sedang dipakai memenuhi syarat tersebut. Pertahankan `composer.lock` agar versi dependensi konsisten.

## 1. Periksa Laragon, PHP, dan Composer

Jalankan Laragon, lalu buka **Terminal** dari Laragon supaya perintah menggunakan PHP yang dipilih Laragon. Di terminal:

```powershell
cd C:\laragon\www\rapiin
php -v
composer --version
php --ini
```

Pastikan versi PHP minimal 8.3, Composer dapat dijalankan, dan `php --ini` menunjukkan file `php.ini` untuk versi PHP Laragon yang sedang aktif. Jika perintah `php` tidak ditemukan atau versinya berbeda, pilih versi PHP dari menu Laragon lalu buka terminal Laragon yang baru.

Proyek ini sudah dibuat. Jika suatu saat membuat salinan proyek baru dari folder `C:\laragon\www`, perintah dasarnya:

```powershell
composer create-project laravel/laravel rapiin
```

Jangan jalankan perintah itu lagi di folder proyek yang sudah ada.

## 2. Aktifkan driver PostgreSQL PHP

Laravel memakai PDO, jadi driver yang wajib adalah `pdo_pgsql`. Di instalasi PHP Laragon yang terdeteksi, DLL `php_pdo_pgsql.dll` tersedia, tetapi ekstensinya saat ini nonaktif.

1. Di Laragon buka **Menu > PHP > php.ini** untuk mengedit konfigurasi PHP aktif.
2. Cari baris `;extension=pdo_pgsql` dan hapus tanda titik koma di depannya:

   ```ini
   extension=pdo_pgsql
   ```

3. Simpan file, lalu pilih **Menu > Restart All** di Laragon. Tutup dan buka kembali terminal Laragon.
4. Verifikasi ekstensi pada PHP CLI:

   ```powershell
   php --ini
   php -m | findstr /I "PDO pgsql"
   ```

   Hasilnya harus memuat `PDO` dan `pdo_pgsql`. Ekstensi `pgsql` non-PDO tidak dibutuhkan Laravel untuk koneksi Eloquent.

Jika PHP menampilkan peringatan gagal memuat ekstensi, pastikan file `php_pdo_pgsql.dll` berada di folder `ext` milik versi PHP yang sama dengan `php.ini`, dan `extension_dir` mengarah ke folder itu. Jangan mengubah `php.ini` versi PHP lain yang tidak dipakai terminal atau Laragon.

## 3. Ambil parameter koneksi dari Supabase

Di dashboard proyek Supabase buka **Project Settings > Database > Connect** (nama/menu dapat berbeda sesuai dashboard), lalu salin parameter koneksi PostgreSQL yang disediakan:

- Host
- Port
- Database
- Username
- Password database

Gunakan parameter untuk metode koneksi yang dipilih. Jangan menebak host atau username: koneksi langsung dan pooler dapat memberikan nilai yang berbeda. Untuk jaringan yang tidak dapat menjangkau alamat direct, lihat pilihan pooler dan salin nilai persis dari dashboard.

Gunakan koneksi terenkripsi. Proyek ini menyiapkan `DB_SSLMODE=require`. Password database hanya untuk koneksi server ke PostgreSQL; **jangan** masukkan Supabase `service_role` key, anon key, atau secret Midtrans sebagai password database.

## 4. Isi `.env` lokal

Buka `.env` di root proyek. Nilai Supabase masih berupa penanda dan wajib diganti dengan detail dari dashboard sebelum pengujian. Bagian database berbentuk:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=HOST_DARI_DASHBOARD
DB_PORT=PORT_DARI_DASHBOARD
DB_DATABASE=NAMA_DATABASE_DARI_DASHBOARD
DB_USERNAME=USERNAME_DARI_DASHBOARD
DB_PASSWORD="PASSWORD_DATABASE_DARI_DASHBOARD"
DB_SSLMODE=require
```

Tanda kutip pada password membantu jika password memiliki karakter khusus seperti `#` atau spasi. Jangan tempel `.env` atau password ke chat, issue, maupun repository. `.env` adalah konfigurasi lokal rahasia; `.env.example` hanya berisi penanda, bukan kredensial.

## 5. Uji koneksi

Setelah menyimpan `.env`, jalankan dari root proyek:

```powershell
php artisan config:clear
php artisan db:show --database=pgsql
```

`db:show` mencoba koneksi dan menampilkan informasi database. Jika berhasil, koneksi Laravel ke Supabase siap. Pada tahap ini jangan jalankan `php artisan migrate`; rancangan migration aplikasi termasuk tahap berikutnya.

Untuk memastikan aplikasi Laravel dapat dijalankan secara lokal:

```powershell
php artisan serve
```

Buka `http://127.0.0.1:8000`, lalu hentikan server dengan `Ctrl+C`.

## Troubleshooting

- **`could not find driver`** — `pdo_pgsql` belum aktif untuk PHP CLI yang menjalankan Artisan. Periksa `php --ini`, aktifkan `extension=pdo_pgsql` pada file itu, restart Laragon, lalu buka terminal baru.
- **`could not translate host name`** — periksa `DB_HOST`; salin tanpa `https://`, spasi, atau awalan `postgres://`.
- **Timeout / connection refused** — periksa port, outbound firewall/jaringan, status proyek Supabase, dan aturan akses jaringan database. Jika endpoint direct tidak dapat dijangkau dari jaringan lokal, coba detail pooler yang disediakan Supabase.
- **`password authentication failed`** — cek pasangan username/password database dan apakah username berasal dari metode koneksi yang sama dengan host/port. Jika password mengandung tanda kutip atau karakter khusus, pastikan format `.env` valid.
- **Masalah SSL** — pastikan `DB_SSLMODE=require` ada dan nilai host/port/user/password berasal dari detail koneksi Supabase yang sama.
- **`relation "migrations" does not exist`** — koneksi dapat saja berhasil, tetapi tabel migration belum dibuat. Jangan mengatasi ini dengan migration acak; migration aplikasi akan dikerjakan di Tahap 2.

Sesudah mengisi `.env`, jika koneksi tetap gagal, kirim teks error yang sudah disamarkan. Jangan kirim password, host privat yang sensitif, atau isi lengkap `.env`.
