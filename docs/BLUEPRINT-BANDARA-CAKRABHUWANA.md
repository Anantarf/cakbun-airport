# Blueprint & Catatan Persiapan Project Baru: Website Bandara Cakrabhuwana (CBN)

Dokumen ini adalah panduan teknis, checklist kebersihan folder, dan katalog opsi upgrade/pembeda untuk membuat website **Bandar Udara Cakrabhuwana (Cirebon)** berbasis arsitektur yang sudah teruji di project **Bandara Kalimarau (BEJ)**.

> **Status Dokumen:** Fase 1 Selesai 100% — Kerangka publik, rebranding, Panel Admin Custom (`4A` Tahap 1–3), Auto WebP (`5B`), BMKG Weather, Polish Unslop, pembersihan aset/seeder lama, dan seluruh 88 test (`php artisan test`) lulus hijau. Siap masuk Fase 2 saat aset resmi & pilihan pembeda siap.

---

## 0. Fase 1: Kerangka Kosongan (Prioritas Saat Ini)

Tahap pertama adalah membuat kerangka kosong dengan struktur menu yang sama persis dengan Kalimarau. Konten diisi placeholder dulu, sedangkan opsi upgrade (Bagian 5) dikerjakan belakangan.

### Keputusan Fase 1
- [x] Lokasi folder: `C:\Users\Ananta Raihan\Kuliah\cakbun`
- [x] Warna (Kategori 1): **Opsi 1A — Mega Mendung Royal** (Indigo `#0F2B5B` + Emas Keraton `#D99B00` + motif Mega Mendung halus)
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
- Admin (Opsi 4A): **Tahap 1, 2, dan 3 (seluruh 14 modul)** sudah selesai dibangun dengan Blade + Tailwind CSS v4 + Alpine.js + Auto WebP (`5B`).
- Seeder: membuat 20 halaman kosong (9 navbar utama + halaman `ppid` + 11 sub-halaman PPID) + 1 akun `super_admin`.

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
| **Nama Folder / Repo** | `kalimarau` | `cakbun` (`C:\Users\Ananta Raihan\Kuliah\cakbun`) — Repo: `https://github.com/Anantarf/cakbun-airport.git` |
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
| **Rich-Text Editor** | Custom Alpine.js Rich Editor (`components/admin/rich-editor.blade.php`) | Mode visual + mode HTML, ringan & tanpa dependensi eksternal |
| **Auto WebP & Media (5B)** | PHP GD murni (`App\Services\AdminImageUploader`) + `sharp` (`optimize:images`) | Otomatis konversi JPG/PNG/WebP ke `.webp` (maks `1600x1200`) saat upload di admin |
| **Widget Cuaca** | API Resmi BMKG (`adm4=32.74.03.1001`, Kalijaga) + fallback Open-Meteo | Endpoint `/weather` (`WeatherController`, cache 15 menit) |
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

### B. Folder & File yang JANGAN Ikut Disalin (Status Pembersihan)
Agar folder `cakbun` bersih dari residu kerjaan Kalimarau:
- [x] `.git/` — sudah diinisialisasi ulang & dihubungkan ke `https://github.com/Anantarf/cakbun-airport.git`
- [x] `node_modules/` & `vendor/` — sudah di-install ulang via `composer install` & `npm install`
- [x] File/folder mentah & sementara: `.tmp/`, `deploy-artifacts/`, `graphify-out/`, `output/`, `storage.zip`, `.playwright-cli/`, `anti-slop/`
- [x] Folder aset mentah Kalimarau di root: `fasilitas/`, `hero/`, `logo maskapai/`, `PPID/`
- [x] Database lokal & cache: `database/database.sqlite` (baru), `database/audit_visual.sqlite`, `.phpunit.result.cache`, `_ide_helper.php`, `_ide_helper_models.php`, `storage/logs/*`
- [x] Command & Service impor legacy Kalimarau (`LegacyImportPages`, `LegacyImportPosts`, `LegacyContentCleaner`, `LegacyMediaImporter`)
- [x] Migrasi patch data khusus Kalimarau (`fix_struktur_organisasi`, `remove_dewan_pengawas`, `clean_struktur_organisasi`)
- [x] Folder & paket **Filament** (`app/Filament/`, `app/Providers/Filament/`, `filament/*`, `AdminPanelProvider`, `FilamentUser`, `FileUpload::configureUsing`)
- [x] Dokumen arsip lama di `docs/archive/`
- [x] Foto fasilitas lama Kalimarau di `storage/app/public/facilities/` sudah dihapus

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
- [x] `composer.json` — sudah diubah ke `cakrabhuwana/website` & paket Filament dihapus
- [x] `.env.example` & `.env` — `APP_NAME`, `APP_URL`, `DB_DATABASE`, `SEED_ADMIN_EMAIL`, `APP_TIMEZONE=Asia/Jakarta`
- [x] `config/home.php` — sambutan Yudhy Anggara R.B.P., S.E., M.A. & mitra operasional CBN
- [x] `config/database.php` — sudah diperbarui
- [x] `.github/workflows/deploy.yml` — `REMOTE_TARGET` ke `/cakbun` & fallback `SSH_HOST` sudah dibersihkan
- [x] `public/manifest.json` & `public/robots.txt` — sudah disesuaikan ke `bandara-cakrabhuwana.com`

### B. SEO, Metadata, Cuaca & Layout Publik
- [x] `resources/views/components/layouts/public.blade.php` — `geo.region=ID-JB`, ARP `-6.756583, 108.539964`, 3 blok JSON-LD (`CBN`/`WICD`)
- [x] `app/Http/Controllers/WeatherController.php` & `resources/js/weather.js` — endpoint `/weather` memakai **API Publik BMKG (`adm4=32.74.03.1001`, Kalijaga Cirebon)** cache 15 menit + fallback Open-Meteo
- [x] `resources/views/home.blade.php` — title, meta description, preload hero
- [x] `resources/views/components/public/header.blade.php` & `footer.blade.php` — alamat Jl. Jenderal Sudirman No. 1 Cirebon 45144, telp `(0231) 484085`, link PPID Kemenhub & IG resmi
- [x] `resources/views/components/public/floating-contact.blade.php` — Telepon Kantor `(0231) 484085` & jam layanan `08.00–16.00 WIB`

### C. Halaman, Partial & Fitur Spesifik Bandara
- [x] `resources/views/components/home/hero.blade.php` (judul fluid `clamp(...)` + sosmed resmi), `faq.blade.php`, `partners.blade.php`, `latest-news.blade.php`
- [x] `resources/views/flights/index.blade.php` (`WIB`) & `app/Models/FlightSchedule.php` (`AIRPORT_ROUTE`)
- [x] `resources/views/contact/index.blade.php`, `resources/views/faq.blade.php`, `resources/views/errors/404.blade.php`
- [x] `resources/views/pages/ppid.blade.php`, `resources/views/pages/show.blade.php`, `resources/views/posts/index.blade.php`, `resources/views/posts/show.blade.php`, `resources/views/search/results.blade.php`
- [x] `resources/views/pages/partials/simadu.blade.php` — dipertahankan sebagai placeholder sesuai keputusan Fase 1

### D. Panel Admin Custom (Pengganti Filament — Opsi 4A)
- [x] Autentikasi admin (`AuthController`, `EnsureAdminAccess`) + `spatie/laravel-permission`
- [x] Seluruh CRUD 14 modul (Tahap 1: Post, Page, FlightSchedule; Tahap 2: Facility, Airline, Announcement, Award, AirportStat; Tahap 3: PpidDocument, ContactMessage, SurveyReport, Media, Redirect, User & Role)
- [x] Rich-text editor ringan (`components/admin/rich-editor.blade.php`, visual + HTML) & Auto WebP (`AdminImageUploader`)

### E. Seeder, Aset & Pengujian (Sisa Tugas Fase 1 & Fase 2)
- [x] `RoleSeeder`, `PageSeeder` (20 halaman termasuk PPID), `DatabaseSeeder`, dan `AdminPanelSmokeTest` (7 passed, 62 assertions)
- [x] **Sisa Fase 1:** Sisa seeder Kalimarau (`AwardSeeder`, `FacilitySeeder`, `PpidDocumentSeeder`, `PublicServiceLinkSeeder`), data maskapai Kalimarau di migrasi `create_airlines_table`, dan `storage/app/public/facilities/` sudah dibersihkan
- [x] **Sisa Fase 1:** Seluruh test suite (`php artisan test`) sudah disesuaikan dan lulus 100% (88 passed, 0 failed)
- [ ] **Fase 2:** Ganti aset placeholder di `public/images/` (logo resmi, foto hero, foto Kepala Bandara, struktur organisasi) & `public/documents/` (PDF standar pelayanan & tarif) dengan berkas resmi Bandara Cakrabhuwana

---

## 5. Katalog Opsi Upgrade & Pembeda (Minimal 3 Opsi per Kategori)

Bagian ini berisi rekomendasi pembeda dari website Kalimarau agar Bandara Cakrabhuwana punya karakter kuat dan nilai tambah nyata. **Pilih 1 opsi (atau kombinasikan) pada setiap kategori.**

---

### Kategori 1: Identitas Visual, Palet Warna & Aksen Khas Cirebon
*Diterapkan pada `resources/css/app.css` (`@theme`) dan layout admin custom.*

- [x] **Opsi 1A — Mega Mendung Royal (Direkomendasikan — Aman & Elegan — DIPILIH)**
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

- [ ] **Opsi 3B — Papan Jadwal Penerbangan Interaktif (Live-Filter FIDS) & Info Penerbangan Latih/Charter** *(Noted — siap dikerjakan di tahap berikutnya: tambah blok 3 kartu Layanan Aviasi Umum / Sekolah Penerbang / Charter di bawah tabel `/jadwal-penerbangan` + ringkasan di beranda)*
  - **Isi:** Upgrade halaman `/jadwal-penerbangan` menjadi tampilan ala papan FIDS bandara (tab *Keberangkatan / Kedatangan*, filter cepat maskapai/tujuan/status tanpa reload halaman via Alpine.js, dan badge status real-time). Jika Cakrabhuwana juga banyak melayani penerbangan charter/sekolah penerbangan (*flight school*), bisa ditambah tab informasi layanan **Aviasi Umum / Charter / Slot Time**.
  - **Cocok untuk:** Menonjolkan operasional spesifik Bandara Cakrabhuwana yang unik (komersial + *general aviation* / sekolah penerbang).

- [ ] **Opsi 3C — Portal Multi-Bahasa (ID / EN) & Asisten Panduan Penumpang**
  - **Isi:** Toggle bahasa **Indonesia / Inggris** pada navigasi, label UI, dan halaman utama + *Interactive Passenger Journey* (stepper visual: *Persiapan -> Check-in -> Pemeriksaan Keamanan -> Boarding* beserta aturan barang bawaan/bagasi).
  - **Cocok untuk:** Meningkatkan standar pelayanan publik & kesiapan wisatawan mancanegara.

- [x] **Opsi 3D — Pusat Layanan & Aduan Terpadu (Tracking Tiket `CBN-YYYY-XXXX`) (DIPILIH & SELESAI)**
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

- [x] **Opsi 5A — Sentralisasi Pengaturan Bandara (`SiteSettings` + Halaman `/admin/settings`) (DIPILIH & SELESAI)**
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

- [ ] **Opsi 6C — Mode Aksesibilitas Instansi Publik (Widget Ramah Disabilitas)** *(Catatan: hindari tombol floating kedua di kiri bawah agar tidak bertabrakan dengan Floating Contact di kanan bawah; jika dibutuhkan nanti, taruh di header/footer)*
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
