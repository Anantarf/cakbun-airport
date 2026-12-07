# Blueprint & Catatan Persiapan Project Baru: Website Bandara Cakrabhuwana (CBN)

Dokumen ini adalah panduan teknis, checklist kebersihan folder, dan katalog opsi upgrade/pembeda untuk membuat website **Bandar Udara Cakrabhuwana (Cirebon)** berbasis arsitektur yang sudah teruji di project **Bandara Kalimarau (BEJ)**.

> **Status Dokumen:** Siap Eksekusi — seluruh keputusan Fase 1 sudah dikunci.

---

## 0. Fase 1: Kerangka Kosongan (Prioritas Saat Ini)

Tahap pertama adalah membuat kerangka kosong dengan struktur menu yang sama persis dengan Kalimarau. Konten diisi placeholder dulu, sedangkan opsi upgrade (Bagian 5) dikerjakan belakangan.

### Keputusan Fase 1
- [x] Lokasi folder: `C:\Users\Ananta Raihan\Kuliah\cakbun`
- [x] Warna (Kategori 1): sama dengan Kalimarau (Navy + Gold)
- [x] Layout Beranda & Hero (Kategori 2): sama dengan Kalimarau
- [x] Fitur Pembeda Penumpang (Kategori 3): **Hold dulu**
- [x] Menu SIMADU: tetap ada sebagai placeholder
- [x] Admin (Kategori 4): **Opsi 4A** (Blade + Tailwind + Alpine.js, tanpa Filament)
- [x] Cakupan admin tahap awal: **Semua modul, dikerjakan bertahap**
  - **Tahap 1**: Login, Dashboard, Berita (`Post`), Halaman (`Page`), Jadwal (`FlightSchedule`) + Auto WebP (`5B`)
  - **Tahap 2**: Fasilitas (`Facility`), Maskapai (`Airline`), Pengumuman (`Announcement`), Penghargaan (`Award`), Statistik (`AirportStat`)
  - **Tahap 3**: Dokumen PPID (`PpidDocument`), Pesan Kontak (`ContactMessage`), Laporan Survei (`SurveyReport`), Media (`Media`), Redirect (`Redirect`), User & Role (`User`)
- [x] Fitur Admin (Kategori 5): **Opsi 5B (Auto WebP di Backend)**
- [x] UX Mobile (Kategori 6): **Opsional / menyusul**
- [x] antislop: dijalankan di akhir, setelah konfirmasi dari user

### Struktur Menu (disalin dari `header.blade.php` Kalimarau)

| Grup | Menu | URL |
|---|---|---|
| — | Beranda | `/` |
| Tentang Kami | Profil Bandara | `/profil-bandara-cakrabhuwana` |
| | Fasilitas Bandara | `/fasilitas-bandara` |
| | Struktur Organisasi | `/struktur-organisasi` |
| Layanan | Tarif Kebandarudaraan | `/tarif-kebandarudaraan` |
| | Standar Pelayanan | `/standar-pelayanan` |
| | Pengajuan Pas Bandara | `/pengajuan-pas-bandara` |
| Informasi | Berita Terkini | `/berita` |
| | FAQ Lengkap | `/faq` |
| Survey dan Pengaduan | Survey Kepuasan & Hasil Tindak Lanjut | `/survey-kepuasan-masyarakat-internal` |
| | SIMADU *(placeholder, layanan khusus Kalimarau)* | `/simadu` |
| | SP4N Lapor | `/sp4n-lapor` |
| — | PPID | `/ppid` (+ link eksternal `https://hubud.kemenhub.go.id/upbu/cakrabhuwana/ppid/kontak`) |
| — | Kontak | `/kontak` |
| *(di luar navbar)* | Jadwal Penerbangan, Pencarian, Sitemap | `/jadwal-penerbangan`, `/search`, `/sitemap.xml` |

### Isi Kerangka Kosongan
- Semua route, controller, model, migration, dan halaman publik di atas ikut dibawa, kontennya diganti placeholder `[Isi ...]`.
- Teks identitas memakai nama, kode `CBN`/`WICD`, koordinat ARP, dan domain `bandara-cakrabhuwana.com`.
- Gambar diganti placeholder abu-abu netral, bukan foto Kalimarau.
- Palet sementara memakai Navy + Gold yang sekarang. Warna Cirebon menyusul setelah Kategori 1 dipilih.
- Admin (Opsi 4A): login + dashboard kosong + CRUD dasar untuk Berita, Halaman, dan Jadwal Penerbangan. Modul lain menyusul.
- Seeder hanya membuat halaman kosong sesuai menu + 1 akun superadmin.

### Data Resmi Bandara (Sudah Terkumpul vs Belum)
- [x] Nomenklatur resmi unit: **Kantor UPBU Kelas III Cakrabhuwana**
- [x] Alamat & kontak: **Jl. Jenderal Sudirman No. 1, Kel. Kalijaga, Kec. Harjamukti, Kota Cirebon, Jawa Barat 45144** | Telp: `(0231) 484085` / `(0231) 484540` | Email: `cakrabhuwana_airport@yahoo.co.id` *(tidak ada nomor WA publik)*
- [x] Jam operasional: Mengikuti jam kerja perkantoran pemerintah (**Senin–Jumat, 08.00–16.00 WIB**) serta jadwal latihan terbang (*flight training*)
- [x] Media sosial resmi: Instagram `@bandara_cakrabhuwanacirebon` & Facebook `Bandar Udara Cakrabhuwana Cirebon`
- [x] Kepala Bandara: **Yudhy Anggara R.B.P., S.E., M.A.** *(menjabat sejak Oktober 2026)* — *[ ] foto resmi menyusul*
- [x] Operasional penerbangan (CBN): Rute reguler komersial **Nihil**; fokus pada **sekolah penerbang** (Angkasa Aviation Academy, Aero Flyer Institute), **charter** (Susi Air / Pelita Air untuk kebutuhan khusus), dan latihan militer/TNI AU
- [x] URL PPID Kemenhub: `https://hubud.kemenhub.go.id/upbu/cakrabhuwana/ppid/kontak`
- [ ] Logo resmi, foto hero, & foto Kepala Bandara *(sementara pakai placeholder)*

---

## 1. Profil Dasar Target Project

| Item | Nilai Baseline (Kalimarau) | Target Baru (Cakrabhuwana) |
|---|---|---|
| **Nama Folder / Repo** | `kalimarau` | `cakbun` (`C:\Users\Ananta Raihan\Kuliah\cakbun`) |
| **Nama Resmi** | Bandar Udara Kalimarau | Bandar Udara Cakrabhuwana |
| **Unit Kerja** | BLU Kantor UPBU Kelas I Kalimarau | Kantor UPBU Kelas III Cakrabhuwana |
| **Kode IATA / ICAO** | `BEJ` / `WAQT` | `CBN` / `WICD` |
| **Lokasi & Region** | Kab. Berau, Kalimantan Timur (`ID-KI`) | Kota Cirebon, Jawa Barat (`ID-JB`) |
| **Koordinat Cuaca & Geo (ARP)** | `2.1532, 117.4260` | `-6.756583, 108.539964` (`06° 45' 23.7" LS 108° 32' 23.87" BT`) |
| **Domain & Email** | `bandara-kalimarau.com` | `bandara-cakrabhuwana.com` (Admin: `admin@bandara-cakrabhuwana.com`, Kontak publik: `cakrabhuwana_airport@yahoo.co.id`) |
| **Stack Utama** | Laravel 11 + Filament 3 + Tailwind CSS v4 + Alpine.js + Vite | **Laravel 11 + Tailwind CSS v4 + Alpine.js + Vite (Tanpa Filament)** |

### Detail Stack Teknologi (Cakrabhuwana)

| Lapisan | Teknologi / Paket | Keterangan |
|---|---|---|
| **Runtime & Backend** | PHP `^8.2`, Laravel `^11.0` | Arsitektur MVC + Blade (konsisten dengan Kalimarau) |
| **Database** | MySQL (`utf8mb4_unicode_ci`) / SQLite (testing) | Sama dengan konfigurasi produksi cPanel |
| **Admin Panel (4A)** | Custom Laravel Blade + Tailwind CSS v4 + Alpine.js | Tanpa Filament; kontrol penuh & ringan |
| **Auth & Hak Akses** | Laravel Auth (custom/Breeze) + `spatie/laravel-permission` `^6.25` | Manajemen role & permission untuk admin |
| **Frontend & Styling** | Tailwind CSS `^4.3` (`@tailwindcss/vite`, `@tailwindcss/typography`), Alpine.js `^3.15` (`@alpinejs/collapse`), Vite `^5.0` | Desain mengikuti Golden Standard Kalimarau |
| **Rich-Text Editor** | Tiptap JS / Quill *(pilih saat Tahap 1)* | Untuk editor Berita & Halaman di admin custom |
| **Auto WebP & Media (5B)** | PHP GD / `intervention/image` (backend) + `sharp` (script `optimize:images`) | Otomatis konversi ke WebP saat upload di admin |
| **PDF Viewer** | `pdfjs-dist` `^4.10` | Untuk pratinjau dokumen PPID, tarif, dan standar pelayanan |
| **Monitoring & Backup** | `sentry/sentry-laravel` `^4.27`, `spatie/laravel-backup` `^9.3` | Opsional aktif via `.env` |
| **Testing & Kualitas Kode** | PHPUnit `^10.5`, Laravel Pint `^1.13` | Smoke test halaman publik, admin, SEO, dan redirect |
| **CI/CD & Hosting** | GitHub Actions -> cPanel via SSH/SCP (`.github/workflows/deploy.yml`) | Build Vite + Composer di runner, deploy arsip ke cPanel |
| **Dihapus dari Kalimarau** | `filament/filament`, `bezhansalleh/filament-shield`, `awcodes/filament-tiptap-editor` | Tidak dipakai di project Cakrabhuwana |

---

## 2. Panduan Agar Folder Baru Tetap Rapi Sejak Awal

### A. Struktur yang WAJIB Dipertahankan (Core)
Saat menyalin project dari `kalimarau` ke folder baru `cakbun` (`C:\Users\Ananta Raihan\Kuliah\cakbun`), bawa komponen inti berikut:
- `app/` — Models (18 model), Controllers, Providers (`AppServiceProvider`), Services *(tanpa `app/Filament/`)*
- `bootstrap/`, `config/`, `database/migrations/`, `database/seeders/`, `lang/`, `routes/`
- `resources/` — `views/`, `css/app.css`, `js/`
- `public/` — `index.php`, `.htaccess`, `robots.txt`, `manifest.json` (aset di `public/images/` & `public/documents/` dikosongkan/diganti)
- `scripts/` — `optimize-images.mjs` (helper konversi WebP via Sharp)
- `tests/` — Feature tests (`PublicPagesSmokeTest`, `AdminPanelSmokeTest`, `SeoAndRedirectTest`, dll.)
- `.github/workflows/deploy.yml`, `.agents/AGENTS.md`, `AGENTS.md`, `composer.json`, `package.json`, `vite.config.js`, `.env.example`, `phpunit.xml`

### B. Folder & File yang JANGAN Ikut Disalin (Bersihkan di Folder Baru)
Agar folder `cakbun` bersih dari residu kerjaan Kalimarau:
- [ ] `.git/` — inisialisasi ulang dengan `git init` untuk repo baru
- [ ] `node_modules/` & `vendor/` — install ulang via `composer install` & `npm install`
- [ ] File/folder mentah & sementara: `.tmp/`, `deploy-artifacts/`, `graphify-out/`, `output/`, `storage.zip`, `.playwright-cli/`, `anti-slop/`
- [ ] Folder aset mentah Kalimarau di root: `fasilitas/`, `hero/`, `logo maskapai/`, `PPID/`
- [ ] Database lokal & cache: `database/database.sqlite`, `database/audit_visual.sqlite`, `.phpunit.result.cache`, `_ide_helper.php`, `_ide_helper_models.php`, `storage/logs/*`
- [ ] Command & Service impor legacy Kalimarau (hapus jika tidak migrasi dari WordPress/web lama Kalimarau):
  - `app/Console/Commands/LegacyImportPages.php`
  - `app/Console/Commands/LegacyImportPosts.php`
  - `app/Services/LegacyContentCleaner.php`
  - `app/Services/LegacyMediaImporter.php`
- [ ] Migrasi patch data khusus Kalimarau (audit sebelum `migrate:fresh` agar tidak menyisipkan teks Kalimarau):
  - `database/migrations/2026_07_29_181909_fix_struktur_organisasi_page_content.php`
  - `database/migrations/2026_08_21_000000_remove_dewan_pengawas_from_pages.php`
  - `database/migrations/2026_08_22_000001_clean_struktur_organisasi_content.php`
- [ ] Folder & paket **Filament** (karena project Cakrabhuwana tidak memakai Filament):
  - Hapus folder `app/Filament/`, `app/Providers/Filament/`, `public/css/filament/`, `public/js/filament/`, `public/css/awcodes/`, `public/js/awcodes/`, `config/filament-shield.php`
  - Hapus dari `composer.json`: `filament/filament`, `bezhansalleh/filament-shield`, `awcodes/filament-tiptap-editor` (dan hapus baris `@php artisan filament:upgrade` di `scripts.post-autoload-dump`)
  - Hapus registrasi `AdminPanelProvider` di `bootstrap/providers.php`
  - Pertahankan `spatie/laravel-permission` untuk manajemen role & hak akses admin custom
- [ ] Dokumen arsip lama di `docs/archive/` (cukup pertahankan `docs/ALUR ADMIN.md`, `docs/GO-LIVE.md`, `docs/SECURITY.md`, dan `docs/PRODUCT.md` lalu sesuaikan namanya)

---

## 3. Standar Desain yang Harus Dijaga (Golden Standard)

Mengacu pada standar visual project ini (`.agents/AGENTS.md`) agar kualitas tetap rapi & konsisten:
1. **Breadcrumb**: Kontainer abu-abu terang (`bg-gray-50 border-b border-gray-200`), teks muted, halaman aktif tebal & gelap.
2. **Hero / Header Halaman Dalam**: Latar putih bersih (`bg-white`), judul ekstra tebal dengan warna primer gelap, deskripsi ringan.
3. **Garis Aksen (Accent Line)**: Garis aksen tebal (`h-1.5 w-20 rounded-full`) tepat di bawah judul halaman — warna mengikuti palet aksen yang dipilih untuk Cakrabhuwana.
4. **Animasi Transisi Masuk**: Staggered fade-in-up dengan Alpine.js (`x-data`, `x-show`, `delay`) + dukungan `prefers-reduced-motion`.
5. **Aksesibilitas & Performa**: Fokus ring jelas (`:focus-visible`), preload gambar hero WebP, dan dukungan `npm run optimize:images`.

---

## 4. Checklist File Rebranding (Kalimarau -> Cakrabhuwana)

Daftar file di project ini yang saat ini masih mengandung referensi *hardcode* Kalimarau / Berau / BEJ / WAQT / SIMADU dan wajib disesuaikan:

### A. Konfigurasi, Environment & Deploy
- [ ] `composer.json` — ubah `name` (`cakrabhuwana/website`), `description`, dan `keywords`
- [ ] `.env.example` & `.env` — `APP_NAME`, `APP_URL`, `DB_DATABASE`, `SEED_ADMIN_EMAIL`, `APP_TIMEZONE` (`Asia/Jakarta` untuk WIB, berbeda dari Berau yang WITA)
- [ ] `config/home.php` — foto hero, nama/jabatan/teks sambutan Kepala Bandara, dan daftar maskapai/rute fallback
- [ ] `config/database.php` — cek nama default database
- [ ] `.github/workflows/deploy.yml` — ubah default `REMOTE_TARGET` (`/home/${SSH_USERNAME}/cakbun`), `SSH_HOST`, dan pastikan GitHub Secrets baru sudah disiapkan
- [ ] `public/manifest.json` & `public/robots.txt` — nama aplikasi, warna tema, dan URL sitemap

### B. SEO, Metadata, Cuaca & Layout Publik
- [ ] `resources/views/components/layouts/public.blade.php` — default title/description, `geo.region` (`ID-JB`), `geo.placename` (`Kota Cirebon`), `geo.position`, serta 3 blok JSON-LD (`WebSite`, `Airport` dengan IATA `CBN` & ICAO `WICD`, dan `GovernmentOrganization`)
- [ ] `resources/js/weather.js` — ubah koordinat Open-Meteo dari Kalimarau ke koordinat ARP Bandara Cakrabhuwana (`latitude=-6.756583&longitude=108.539964`)
- [ ] `resources/views/home.blade.php` — title, meta description, preload hero
- [ ] `resources/views/components/public/header.blade.php` & `footer.blade.php` — logo, alamat, jam operasional, link media sosial, copyright
- [ ] `resources/views/components/public/floating-contact.blade.php` — nomor WhatsApp / telepon / kanal pengaduan

### C. Halaman, Partial & Fitur Spesifik Bandara
- [ ] `resources/views/components/home/hero.blade.php`, `faq.blade.php`, `partners.blade.php`, `latest-news.blade.php`
- [ ] `resources/views/flights/index.blade.php` & `app/Models/FlightSchedule.php` — ganti kode default `BEJ` ke `CBN` dan opsi rute/maskapai
- [ ] `resources/views/contact/index.blade.php`, `resources/views/faq.blade.php`, `resources/views/errors/404.blade.php`
- [ ] `resources/views/pages/ppid.blade.php`, `resources/views/pages/show.blade.php`, `resources/views/posts/index.blade.php`, `resources/views/posts/show.blade.php`, `resources/views/search/results.blade.php`
- [ ] Audit `resources/views/pages/partials/`:
  - `simadu.blade.php` — **Keputusan Fase 1:** tetap dipertahankan sementara sebagai placeholder (konten diganti placeholder Cakrabhuwana)
  - `profil-bandara-extras.blade.php`, `tarif-kebandarudaraan.blade.php`, `pengajuan-pas-bandara.blade.php`, `standar-pelayanan.blade.php`, `maklumat-standar-biaya.blade.php`, `survey-kepuasan.blade.php`, `hasil-dan-tindak-lanjut.blade.php`, `sp4n-lapor.blade.php`
- [ ] `resources/views/components/page-structure-image.blade.php` & `carousel.blade.php`

### D. Panel Admin Custom (Pengganti Filament)
- [ ] Siapkan autentikasi admin (misal `laravel/breeze` atau auth controller custom) + middleware role via `spatie/laravel-permission`
- [ ] Bangun halaman CRUD untuk modul inti yang dipakai dari Kalimarau: Berita (`Post`), Halaman (`Page`), Jadwal Penerbangan (`FlightSchedule`), Maskapai (`Airline`), Fasilitas (`Facility`), Dokumen PPID (`PpidDocument`), Pengumuman (`Announcement`), Pesan Kontak (`ContactMessage`), Penghargaan (`Award`), Laporan Survei (`SurveyReport`), Statistik (`AirportStat`), Media (`Media`), Redirect (`Redirect`), dan Pengguna (`User`)
- [ ] Pasang rich-text editor ringan untuk Berita & Halaman (misal **Tiptap JS**, **Quill**, atau **TinyMCE** — tanpa ketergantungan plugin Filament)

### E. Seeder, Aset & Pengujian
- [ ] `database/seeders/` — perbarui `PageSeeder`, `FacilitySeeder`, `AwardSeeder`, `PpidDocumentSeeder`, `PublicServiceLinkSeeder`, `SurveyReportSeeder`, `DatabaseSeeder`
- [ ] `public/images/` — ganti seluruh gambar Kalimarau (logo header/BLU/PPID, hero, kepala bandara, struktur organisasi, infografis PPID, QR survei, logo maskapai yang relevan)
- [ ] `public/documents/` — ganti PDF standar pelayanan & tarif kebandarudaraan
- [ ] `tests/Feature/` — update ekspektasi teks/slug di `PublicPagesSmokeTest`, `FlightScheduleVisibilityTest`, `CmsConsistencyTest`, `SeoAndRedirectTest`, `AwardTest`, `PpidSeederIntegrityTest`, serta **tulis ulang** `AdminPanelSmokeTest` untuk panel admin custom (`4A`)

---

## 5. Katalog Opsi Upgrade & Pembeda (Minimal 3 Opsi per Kategori)

Bagian ini berisi rekomendasi pembeda dari website Kalimarau agar Bandara Cakrabhuwana punya karakter kuat dan nilai tambah nyata. **Pilih 1 opsi (atau kombinasikan) pada setiap kategori.**

---

### Kategori 1: Identitas Visual, Palet Warna & Aksen Khas Cirebon
*Diterapkan pada `resources/css/app.css` (`@theme`) dan layout admin custom.*

- [ ] **Opsi 1A — Mega Mendung Royal (Direkomendasikan — Aman & Elegan)**
  - **Palet:** Primer **Deep Indigo / Royal Cerulean** (`#0F2B5B` / `#133B7C`), Aksen **Emas Keraton** (`#D99B00` / `#F5B82E`), Sekunder **Biru Awan** (`#2B7CC2`), Surface `#F6F8FC`.
  - **Sentuhan Cirebon:** Watermark pola garis lengkung **Mega Mendung** super tipis (opacity 3–5%) pada latar footer, header strip, dan divider antar section.
  - **Kesan:** Tetap formal ala instansi Kemenhub, namun langsung terasa berbeda dan berkarakter Cirebon.

- [ ] **Opsi 1B — Keraton Heritage (Hangat & Berwibawa)**
  - **Palet:** Primer **Deep Slate Navy** (`#14213D`), Aksen **Terakota / Merah Bata Keraton** (`#B23A2B` atau `#C04A36`) dipadu **Warm Gold** (`#D49A3A`), Surface `#FAF9F6` (putih gading hangat).
  - **Sentuhan Cirebon:** Terinspirasi arsitektur bata merah Keraton Kasepuhan/Kanoman & Gua Sunyaragi, dengan tipografi editorial yang tegas.
  - **Kesan:** Sangat beda dari website bandara pada umumnya yang dominan biru standar; cocok jika ingin kesan budaya & pariwisata yang menonjol.

- [ ] **Opsi 1C — Pesisir Modern / Aviation Teal (Segar & Kontemporer)**
  - **Palet:** Primer **Deep Ocean Teal** (`#0A3D4C`), Aksen **Amber Sunrise** (`#E89D1A`), Sekunder **Cyan Sky** (`#1D8FA3`), Surface `#F4F9FA`.
  - **Sentuhan Cirebon:** Mencerminkan Cirebon sebagai kota pesisir Pantura + nuansa aviasi modern dengan garis geometris bersih.
  - **Kesan:** Paling segar, modern, dan *tech-forward* dibanding versi Kalimarau.

---

### Kategori 2: Tata Letak Beranda (Hero & Struktur Section)
*Diterapkan pada `resources/views/home.blade.php` dan komponen `resources/views/components/home/*`.*

- [ ] **Opsi 2A — Split Hero + Quick Action Dock**
  - **Konsep:** Hero dibagi dua sisi di desktop (kiri: headline, status operasional bandara & widget cuaca Cirebon real-time, serta tombol aksi cepat seperti *Jadwal*, *Akses Bandara*, *Layanan*; kanan: foto utama/slider Bandara Cakrabhuwana dengan bingkai modern).
  - **Pembeda:** Berbeda jelas dari hero full-bleed konvensional dan informasi penting langsung terbaca tanpa scroll (*above the fold*).

- [ ] **Opsi 2B — Full-Bleed Atmospheric Hero + Floating Flight/Search Bar**
  - **Konsep:** Foto (atau video loop ringan <5MB) layar penuh dengan overlay gradien halus + bar pencarian cepat melayang di bagian bawah hero untuk langsung cari jadwal penerbangan, layanan, atau dokumen PPID.
  - **Pembeda:** Terasa seperti portal bandara internasional modern (gaya minimalis & sinematik).

- [ ] **Opsi 2C — Editorial Bento Showcase**
  - **Konsep:** Bagian *Fasilitas* dan *Statistik Bandara* dirombak menjadi **Bento Grid** asimetris (kartu utama lebih besar dengan foto berkualitas tinggi, kartu pendamping menampilkan metrik operasional & layanan unggulan).
  - **Pembeda:** Tampilan lebih terkurasi dan tidak repetitif seperti grid 3 kolom standar.

---

### Kategori 3: Fitur Pembeda untuk Penumpang & Masyarakat
*Penambahan halaman/komponen baru di luar fitur standar Kalimarau.*

- [ ] **Opsi 3A — Panduan Akses, Transportasi & Destinasi Sekitar Cirebon**
  - **Isi:** Halaman/section khusus berisi panduan menuju bandara (jarak & estimasi waktu dari Stasiun Kejaksan/Prujakan, Tol Cipali/Palikanci, layanan taksi/shuttle/parkir) + kartu singkat destinasi ikonik Cirebon (Keraton Kasepuhan, Batik Trusmi, Kuliner Empal Gentong).
  - **Cocok untuk:** Bandara yang juga mendukung pariwisata & mobilitas regional Jawa Barat/Ciayumajakuning.

- [ ] **Opsi 3B — Papan Jadwal Penerbangan Interaktif (Live-Filter FIDS) & Info Penerbangan Latih/Charter**
  - **Isi:** Upgrade halaman `/jadwal-penerbangan` menjadi tampilan ala papan FIDS bandara (tab *Keberangkatan / Kedatangan*, filter cepat maskapai/tujuan/status tanpa reload halaman via Alpine.js, dan badge status real-time). Jika Cakrabhuwana juga banyak melayani penerbangan charter/sekolah penerbangan (*flight school*), bisa ditambah tab informasi layanan **Aviasi Umum / Charter / Slot Time**.
  - **Cocok untuk:** Menonjolkan operasional spesifik Bandara Cakrabhuwana yang unik (komersial + *general aviation* / sekolah penerbang).

- [ ] **Opsi 3C — Portal Multi-Bahasa (ID / EN) & Asisten Panduan Penumpang**
  - **Isi:** Toggle bahasa **Indonesia / Inggris** pada navigasi, label UI, dan halaman utama + *Interactive Passenger Journey* (stepper visual: *Persiapan -> Check-in -> Pemeriksaan Keamanan -> Boarding* beserta aturan barang bawaan/bagasi).
  - **Cocok untuk:** Meningkatkan standar pelayanan publik & kesiapan wisatawan mancanegara.

- [ ] **Opsi 3D — Pusat Layanan & Aduan Terpadu (Tracking Tiket Ringan)**
  - **Isi:** Saat masyarakat mengirim pesan/pengaduan di halaman `/kontak`, sistem menghasilkan nomor tiket unik (misal `CBN-2026-XXXX`) sehingga pelapor bisa mengecek status tindak lanjut (Diterima / Diproses / Selesai) langsung di web.
  - **Cocok untuk:** Nilai tambah besar untuk evaluasi Zona Integritas (ZI/WBK/WBBM) & layanan publik instansi pemerintah.

---

### Kategori 4: Arsitektur Admin Panel (Pengganti Filament)
*Pilihan teknologi untuk membangun panel admin `/admin` sendiri agar ringan, fleksibel, dan bebas dari Filament.*

- [x] **Opsi 4A — Custom Admin Blade + Tailwind CSS v4 + Alpine.js (Direkomendasikan — Paling Ringan & Konsisten — DIPILIH)**
  - **Konsep:** Panel admin dibangun 100% memakai Blade + Tailwind + Alpine.js (sama persis dengan stack frontend), ditambah auth ringan (custom / Laravel Breeze) dan editor Tiptap/Quill.
  - **Kelebihan:** Nol ketergantungan framework admin berat, tampilan bisa dirancang 100% menyatu dengan tema Cakrabhuwana, build cepat, dan sangat mudah di-deploy di cPanel.

- [ ] **Opsi 4B — Admin SPA dengan Inertia.js + Vue 3 / React**
  - **Konsep:** Halaman publik tetap Blade (agar SEO maksimal), sedangkan area `/admin` memakai Inertia.js + Vue/React untuk pengalaman tabel, filter, modal, dan form yang instan tanpa reload halaman.
  - **Kelebihan:** UX admin paling modern dan responsif seperti aplikasi SaaS, sangat enak untuk kelola jadwal penerbangan & media.

- [ ] **Opsi 4C — Admin Interaktif dengan Livewire 3 (Tanpa Filament)**
  - **Konsep:** Tetap menulis logika di PHP (tanpa banyak JS) menggunakan komponen Livewire murni + styling Tailwind buatan sendiri.
  - **Kelebihan:** Pencarian real-time, pagination, dan upload file terasa interaktif tanpa harus menanggung beban CSS/konvensi Filament.

---

### Kategori 5: Upgrade Arsitektur Teknis & Fitur Admin
*Perbaikan di balik layar agar website jauh lebih mudah dikelola dibanding versi Kalimarau.*

- [ ] **Opsi 5A — Sentralisasi Pengaturan Bandara (`config/airport.php` + Halaman `SiteSettings` di Admin)**
  - **Upgrade:** Semua data yang sebelumnya *hardcode* di Blade (nama bandara, kode IATA/ICAO, alamat, koordinat peta/cuaca, nomor WA, link sosmed, teks & foto sambutan Kepala Bandara, jam operasional) dipindahkan ke **Menu Pengaturan Situs di Admin** (dengan fallback config).
  - **Dampak:** Admin bisa mengganti Kepala Bandara, kontak, atau pengumuman tanpa perlu menyentuh kode/deploy ulang. *(Sangat direkomendasikan!)*

- [x] **Opsi 5B — Modul Media & Optimasi Gambar Otomatis di Backend (DIPILIH)**
  - **Upgrade:** Saat admin mengunggah foto berita, fasilitas, atau banner, sistem otomatis mengonversi ke **WebP** dan membuat variasi ukuran (*thumbnail* & *desktop*) sehingga website selalu cepat tanpa harus menjalankan script manual.
  - **Dampak:** Skor Lighthouse / Core Web Vitals tetap tinggi jangka panjang.

- [ ] **Opsi 5C — Dashboard Analitik & Audit Kepatuhan Publik di Admin**
  - **Upgrade:** Menambah ringkasan dashboard admin untuk memantau tren kunjungan halaman (memanfaatkan model `Visitor` yang sudah ada), kategori aduan terbanyak dari `ContactMessage`, dan status dokumen PPID yang belum diperbarui tahun berjalan.
  - **Dampak:** Admin & pimpinan UPBU langsung mendapat ringkasan performa portal setiap kali login.

---

### Kategori 6: Upgrade Interaktivitas & Pengalaman Mobile
*Peningkatan rasa penggunaan (UX polish) terutama untuk pengunjung HP.*

- [ ] **Opsi 6A — Mobile Quick-Action Bottom Bar**
  - **Konsep:** Di layar HP, tambahkan *bottom navigation bar* tipis yang berisi 4 pintasan utama: *Beranda*, *Jadwal*, *Layanan*, dan *Kontak/Cari*.
  - **Dampak:** Jauh lebih nyaman dipakai penumpang dengan satu tangan saat di jalan menuju bandara.

- [ ] **Opsi 6B — Smart Global Search (Command Palette / Live Preview)**
  - **Konsep:** Pencarian di header menampilkan hasil instan (*live dropdown*) yang dikelompokkan per kategori (Berita, Halaman Layanan, Dokumen PPID, Jadwal) sebelum user menekan Enter.
  - **Dampak:** Pengunjung tidak perlu klik berkali-kali mencari formulir atau dokumen PPID.

- [ ] **Opsi 6C — Mode Aksesibilitas Instansi Publik (Widget Ramah Disabilitas)**
  - **Konsep:** Tombol kecil di sudut halaman untuk memperbesar/memperkecil ukuran teks, mode kontras tinggi, dan garis bawah semua tautan (standar website instansi pemerintah modern).
  - **Dampak:** Mendukung kepatuhan aksesibilitas layanan publik & nilai plus saat penilaian website UPT Kemenhub.

---

## 6. Rekomendasi Paket Siap Pilih (Jika Ingin Cepat Memutuskan)

Jika ingin langsung memilih kombinasi yang seimbang tanpa bingung memilih satu per satu:

| Paket | Kombinasi Opsi | Karakter Hasil | Estimasi Effort |
|---|---|---|---|
| **Paket 1: Elegan & Cepat Tayang** | `1A` (Mega Mendung Royal) + `2A` (Split Hero) + `4A` (Admin Blade+Alpine) + `5A` (Settings Terpusat) | Cepat jadi, ringan tanpa Filament, mudah dikelola admin, identitas Cirebon kuat | Ringan – Sedang |
| **Paket 2: Fokus Operasional & Wisata Cirebon** | `1B` atau `1A` + `2C` (Bento) + `3A` (Akses & Wisata) + `3B` (FIDS & Aviasi Umum) + `4A` + `5A` + `6A` | Pembeda sangat terasa bagi penumpang & masyarakat Cirebon | Sedang |
| **Paket 3: Standar Unggulan UPT / ZI-WBK** | `1A` + `2B` (Atmospheric Hero) + `3D` (Tracking Aduan) + `4B` (Admin Inertia) + `5A` + `5C` (Dashboard Analitik) + `6C` (Widget Aksesibilitas) | Sangat kuat untuk penilaian layanan publik, PPID, dan Zona Integritas | Sedang – Tinggi |

---

## 7. Urutan Eksekusi Fase 1

1. **Cloning Bersih & Lepas Filament**: Salin folder `kalimarau` -> `C:\Users\Ananta Raihan\Kuliah\cakbun` tanpa folder residu & tanpa file/paket Filament (Bagian 2B), lalu `git init`, `composer install`, `npm install`.
2. **Rebranding Kerangka Kosongan**: Terapkan identitas Cakrabhuwana (`CBN`/`WICD`, ARP `-6.756583, 108.539964`, `bandara-cakrabhuwana.com`, `Kantor UPBU Kelas III Cakrabhuwana`), isi konten halaman & gambar dengan placeholder netral, pertahankan palet Navy + Gold & layout Kalimarau (Bagian 4).
3. **Bangun Panel Admin Custom (`4A`) Bertahap + Auto WebP (`5B`)**:
   - **Tahap 1**: Login, Dashboard, Berita, Halaman, Jadwal + layanan Auto WebP backend (`5B`).
   - **Tahap 2**: Fasilitas, Maskapai, Pengumuman, Penghargaan, Statistik.
   - **Tahap 3**: Dokumen PPID, Pesan Kontak, Laporan Survei, Media, Redirect, User & Role.
4. **Verifikasi Otomatis**: Jalankan `php artisan migrate:fresh --seed`, `npm run build`, `php artisan test`, dan pastikan tidak ada lagi sisa teks `kalimarau` / `berau` / `BEJ` / `WAQT`.
5. **Audit `antislop` (Di Akhir)**: Setelah kerangka selesai, konfirmasi ke user terlebih dahulu sebelum menjalankan pemeriksaan kerapian UI & teks (`antislop`).
6. **Fase 2 (Menyusul)**: Isi data resmi yang masih kosong + eksekusi opsi pembeda dari Bagian 5 (Kategori 1, 3, 5A/5C, 6) bila sudah diputuskan.
