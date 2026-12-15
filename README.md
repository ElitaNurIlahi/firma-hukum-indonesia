# FIRMA HUKUM INDONESIA

Website bilingual (Indonesia/Inggris) dan CMS firma hukum berbasis Laravel. Situs publiknya berupa portal riset dan wawasan hukum bergaya editorial: pusat data peraturan, asisten riset, intelijen regulasi, klinik hukum, serta layanan dan profil firma.

> **Kebijakan konten.** Klaim tentang firma, klien, testimoni, penghargaan, dan sertifikasi **hanya** boleh tampil dari data nyata yang sudah disetujui dan dipublikasikan di CMS. Jangan menambahkan badge (ISO, KAN, dll.), angka, atau penghargaan karangan di template.

## Stack

- Laravel 12, PHP 8.3+, MySQL 8
- Filament 3, Livewire 3
- Spatie Translatable, Media Library, Activitylog, Permission
- Filament Shield dan mcamara Laravel Localization
- Vite 7, Tailwind CSS 4, Alpine.js 3 (plugin focus & collapse), GSAP 3 (ScrollTrigger, SplitText), Lenis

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
   php artisan storage:link
   php artisan make:filament-user
   php artisan shield:super-admin --user=<user_id> --panel=admin --no-interaction
   ```

   Ganti `<user_id>` dengan ID akun admin yang baru dibuat. Panel admin tersedia di `/admin`; halaman publik memakai prefix `/id` dan `/en`.

7. Untuk pengembangan aset, jalankan `npm run dev`. Worker antrean lokal dapat dijalankan dengan `php artisan queue:work`.

Alternatif tanpa virtual host: `composer run dev` menjalankan server, queue, log, dan Vite sekaligus.

## Halaman publik

Semua URL diterjemahkan per bahasa (`lang/{id,en}/routes.php`), dan pengalih bahasa di header memetakan setiap halaman ke padanannya.

| Halaman | Indonesia | English | Sumber data |
| --- | --- | --- | --- |
| Beranda (4 pilar) | `/id` | `/en` | CMS |
| Mode Riset (pusat data + asisten) | `/id/riset` | `/en/research` | CMS |
| Klinik Hukum | `/id/klinik` | `/en/legal-clinic` | CMS |
| Jawaban klinik | `/id/klinik/{slug}` | `/en/legal-clinic/{slug}` | CMS |
| Ajukan pertanyaan (POST) | `/id/klinik/ajukan` | `/en/legal-clinic/ask` | Disimpan ke **Konsultasi** di CMS |
| Artikel wawasan | `/id/wawasan/{slug}` | `/en/insights/{slug}` | CMS (Artikel wawasan) |
| Halaman bebas | `/id/halaman/{slug}` | `/en/pages/{slug}` | CMS (Halaman) |
| Pencarian (JSON, untuk `Ctrl/⌘ + K`) | `/id/cari?q=&scope=` | `/en/search?q=&scope=` | CMS |

Struktur beranda mengikuti empat pilar navigasi (lihat `app/Support/Navigation.php`):

1. **Riset & Intelijen**: asisten riset AI, Pusat Data (5 koleksi), Analisis Hukum, Intelijen Regulasi dengan skala dampak.
2. **Solusi & Layanan**: bento grid layanan korporat dan area praktik dari CMS.
3. **Wawasan Hukum**: insight dari CMS, kanal berita, Klinik Hukum (16 kategori), indeks jurnal/video/infografik.
4. **Acara, Edukasi & Firma**: acara, kelas daring, pendidikan profesi advokat, penghargaan dan tim praktisi dari CMS.

### Data CMS vs. data contoh

- **Konten situs:** artikel (dengan gambar sampul), praktisi (dengan foto), area praktik, penghargaan, testimoni (hanya yang punya bukti consent), kantor, halaman bebas (`/id/halaman/{slug}`, otomatis tampil di footer), dan tautan footer.
- **Portal hukum:** peraturan & putusan, intelijen regulasi, klinik hukum dan kategorinya, acara, kelas daring, dan seri analisis. Acara yang sudah lewat hilang sendiri dari beranda.
- **Teks situs** (`/admin/teks-situs`): nama firma, hero, judul bagian, menu, dan footer dalam dua bahasa. Nilai bawaan ada di `lang/{id,en}/portal.php`; hanya perubahannya yang disimpan di database.
- **Dasbor** (`/admin`): antrean yang perlu ditindaklanjuti, konsultasi terbaru, dan jumlah konten terbit, draf, serta data contoh. Isinya mengikuti izin tiap role.
- **Tampilan admin:** `resources/css/admin.css`, dimuat setelah CSS bawaan Filament dan memakai warna serta bentuk situs publik. Jalankan `npm run build` setelah mengubahnya.
- **Data contoh:** `PortalContentSeeder` mengisi Portal hukum dengan peraturan dan putusan nyata, hanya bila tabelnya masih kosong. Entri bertanda `Data contoh` membuat bagiannya diberi label di situs. Koleksi yang belum bisa diisi akurat (Yurisprudensi, Peraturan Daerah) sengaja dibiarkan kosong.
- Fitur bertanda **"Segera"** (jurnal, video & podcast, infografik, liputan mendalam, solusi kampus) belum punya halaman.
- **Asisten riset** saat ini menelusuri dan menautkan dokumen lewat endpoint pencarian; belum memanggil model AI dan tidak menyusun jawaban.

## Arsitektur frontend

```
resources/
├── css/app.css              # Design tokens (@theme) + komponen editorial
├── js/
│   ├── app.js               # Bootstrap Alpine + plugin, lalu motion
│   ├── ui.js                # Store global: menu, palette, drawer, shortcut Ctrl/⌘+K
│   ├── components.js        # siteHeader, tabs, commandPalette, research, readingProgress
│   └── motion.js            # Lenis + GSAP ScrollTrigger/SplitText
└── views/
    ├── layouts/site.blade.php
    ├── partials/            # header, mega-menu, command-palette, drawer, footer, article-meta
    ├── components/          # <x-glyph>, <x-impact>, <x-sample-badge>
    ├── home.blade.php
    ├── research/index.blade.php
    ├── clinic/{index,show}.blade.php
    └── insights/show.blade.php
```

> Ikon memakai `<x-glyph name="…">`, bukan `<x-icon>`, karena nama itu sudah dipakai blade-icons bawaan Filament.

### Design tokens

Didefinisikan di blok `@theme` pada `resources/css/app.css`, sehingga langsung tersedia sebagai utility Tailwind (`bg-obsidian`, `text-crimson`, `font-display`, `ease-[var(--ease-editorial)]`, …).

| Kelompok | Token |
| --- | --- |
| Permukaan gelap | `obsidian #0A0A0B`, `charcoal #141416`, `graphite #1D1D20` |
| Permukaan terang | `alabaster #F8F7F4`, `paper #FFFFFF`, `stone #EFEDE8` |
| Garis | `line #E2E0DB`, `line-dark rgba(255,255,255,.12)` |
| Aksen | `crimson #9E1B32` (di permukaan terang), `brass #C5A059` (di permukaan gelap), dipisah demi kontras |
| Dampak | `impact-high`, `impact-mid`, `impact-low` |
| Tipografi | `font-sans` Plus Jakarta Sans untuk semua teks (judul: `.display`, `.headline`, `.title`, `.font-display`; angka dan metadata: `.meta`) |
| Ukuran | `text-display`, `text-headline`, `text-title`, `text-micro` |
| Ruang | `spacing-gutter`, `spacing-section`, `spacing-header` |
| Gerak | `ease-editorial cubic-bezier(.16,1,.3,1)`, `ease-elastic`, `duration-fast/base/slow/reveal` |

Font dimuat dari fonts.bunny.net. Kelas `.on-dark` pada sebuah kontainer membalik warna border, chip, field, dan focus ring untuk permukaan gelap.

### Gerak (motion)

| Atribut / kelas | Efek |
| --- | --- |
| `.mask-line` | Headline hero muncul baris per baris (CSS, jalan tanpa menunggu JS) |
| `data-reveal` | Headline seksi: masked line reveal via SplitText saat masuk viewport |
| `data-hairline` | Garis pemisah tergambar dari kiri ke kanan |
| `data-clip` / `data-clip-inner` | Clip-path reveal + zoom-out halus |
| `data-stagger` / `data-stagger-item` | Baris feed muncul berurutan (50 ms) |
| `data-parallax="n"` | Parallax berbasis scroll |
| `data-magnetic` | Tombol tertarik ke kursor (hanya pointer presisi) |
| `.tab-indicator` | Garis bawah tab berpindah secara elastis |

Semua animasi hanya memakai `transform`, `opacity`, dan `clip-path`. Jika pengguna mengaktifkan `prefers-reduced-motion`, Lenis dan GSAP tidak dijalankan dan animasi CSS dimatikan. Konten tetap terlihat meskipun JavaScript gagal dimuat.

### Aksesibilitas

Skip link, `Ctrl/⌘ + K` atau `/` untuk pencarian, combobox dengan navigasi panah, focus trap pada palette dan drawer, `inert` pada konten di belakang mega-menu, tab yang bisa dipakai dengan keyboard, serta `Esc` untuk menutup overlay.

## Keamanan

- HTML insight dari RichEditor disanitasi dengan `Str::sanitizeHtml()` sebelum dirender, karena role Penulis dapat mengisinya.
- Formulir klinik divalidasi, dibatasi 5 kiriman per 10 menit, mewajibkan persetujuan, dan disimpan ke tabel `consultations` dengan encrypted casts.
- Endpoint pencarian dibatasi 60 permintaan per menit dan hanya mengembalikan konten yang sudah dipublikasikan.

## Pengujian

```powershell
php artisan test
vendor\bin\pint
```

`tests/Feature/PortalPagesTest.php` mencakup halaman publik, pencarian, penyimpanan pertanyaan klinik, sanitasi HTML, dan redirect slug antarbahasa.

## Status tahap

Fondasi CMS Filament 3 mencakup CRUD konten bilingual, pengacara, praktik, insight, klien/testimoni, karier, booking/konsultasi, inbox, newsletter, SEO, pengaturan situs, dan pengguna. Role memakai permission checks per resource; Penulis hanya melihat dan mengubah insight miliknya, sedangkan pengaturan role dan ekspor data sensitif dibatasi permission khusus. Data konsultasi, booking, pesan, newsletter, dan lamaran memakai encrypted casts. Dokumen, lampiran, dan bukti persetujuan disimpan pada disk privat; klien/testimoni memerlukan aksi pencatatan consent beserta bukti sebelum data dapat ditampilkan publik.

Frontend portal (beranda, mode riset, klinik, artikel, pencarian) sudah terpasang dan terhubung ke CMS untuk konten yang modelnya tersedia.

Belum selesai sebelum produksi:

- Halaman publik untuk studi kasus, klien, dan lowongan; layar admin Blok beranda, Metadata SEO, Redirect, Pengaturan situs, dan Pengaturan aksesibilitas belum memengaruhi situs.
- Integrasi AI untuk asisten riset, serta akun pengguna dan langganan PRO.
- Isi halaman korporat di footer (buat lewat menu **Halaman** di CMS).
- Migrasi MySQL Laragon, alur autentikator 2FA, enkripsi file at-rest, dan pemeriksaan visual serta aksesibilitas di browser.
