# FIRMA HUKUM INDONESIA

Website bilingual dan CMS firma hukum berbasis Laravel. Konten contoh firma, klien, testimoni, dan penghargaan belum ditambahkan; jangan tampilkan klaim tersebut sebelum mendapat persetujuan dan data nyata.

## Stack saat ini

- Laravel 12, PHP 8.3+, MySQL 8
- Filament 3, Livewire 3
- Spatie Translatable, Media Library, Activitylog, Permission
- Filament Shield dan mcamara Laravel Localization
- Vite, Tailwind CSS 4

Proyek tidak menggunakan Docker atau Redis. Queue, cache, dan session memakai database.

## Menjalankan dengan Laragon (Windows)

1. Pasang Laragon dengan PHP 8.3+, MySQL 8, Composer, dan Node.js LTS. Aktifkan ekstensi PHP `intl`, `gd`, `zip`, `exif`, `fileinfo`, `mbstring`, `pdo_mysql`, dan `bcmath`.
2. Jalankan Apache/Nginx dan MySQL dari Laragon, lalu buat database kosong:

   ```powershell
   mysql -u root -p -e "CREATE DATABASE firma_hukum_indonesia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

3. Buat virtual host `namafirma.test` yang document root-nya mengarah ke `D:\MAGANGHUB 2026 BATCH 2\firma-hukum-indonesia\public`, tambahkan `127.0.0.1 namafirma.test` ke file `C:\Windows\System32\drivers\etc\hosts`, lalu restart web server Laragon.
4. Dari terminal:

   ```powershell
   Set-Location "D:\MAGANGHUB 2026 BATCH 2\firma-hukum-indonesia"
   Copy-Item .env.example .env
   composer install
   php artisan key:generate
   npm install
   npm run build
   ```

5. Atur kredensial database di `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Nilai awal sudah memakai `firma_hukum_indonesia`, `root`, timezone `Asia/Jakarta`, dan URL `http://namafirma.test`.
6. Jalankan migrasi dan siapkan role serta akun admin:

   ```powershell
   php artisan migrate --no-interaction
   php artisan db:seed --no-interaction
   php artisan make:filament-user
   php artisan shield:super-admin --user=<user_id> --panel=admin --no-interaction
   ```

   Ganti `<user_id>` dengan ID akun admin yang baru dibuat. Panel admin tersedia di `/admin`; halaman publik memakai prefix `/id` dan `/en`.
7. Untuk pengembangan aset, jalankan `npm run dev`. Worker antrean lokal dapat dijalankan dengan `php artisan queue:work`.

## Status tahap

Fondasi CMS Filament 3 mencakup CRUD konten bilingual, pengacara, praktik, insight, klien/testimoni, karier, booking/konsultasi, inbox, newsletter, SEO, pengaturan situs, dan pengguna. Role memakai permission checks per resource; Penulis hanya melihat dan mengubah insight miliknya, sedangkan pengaturan role dan ekspor data sensitif dibatasi permission khusus. Data konsultasi, booking, pesan, newsletter, dan lamaran memakai encrypted casts. Dokumen, lampiran, dan bukti persetujuan disimpan pada disk privat; klien/testimoni memerlukan aksi pencatatan consent beserta bukti sebelum data dapat ditampilkan publik.

Migrasi telah diuji pada SQLite sementara; migrasi MySQL Laragon belum dijalankan. Frontend yang sepenuhnya digerakkan CMS, alur autentikator 2FA, enkripsi file at-rest, dan pemeriksaan akhir aksesibilitas masih perlu diselesaikan sebelum produksi.
