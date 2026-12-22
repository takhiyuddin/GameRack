# Dokumentasi Final Project & Panduan Presentasi — GameRack

**Mata Kuliah:** Pemrograman Web Lanjut  
**Dosen Pengampu:** Irma Rofni Wulandari, S.Pd., M.Eng.  
**Nama Aplikasi:** GameRack — Katalog Game & Wishlist (RAWG API)  
**Teknologi Utama:** Laravel 13 (PHP 8.4), MySQL / MariaDB, RAWG Video Games Database API, Blade, Tailwind CSS v4  
**Live Hosting (Nilai Tambah):** `https://gameracks.up.railway.app`

---

## 1. Draf Isian Form Pendaftaran Tema (Siap Salin)

> **Penting:** Segera isi form pendaftaran tema dari dosen sebelum batas waktu agar terjadwal presentasi dan tidak mendapat nilai default 0.

- **Judul / Tema Website:** GameRack — Sistem Informasi Katalog Game & Manajemen Wishlist Terintegrasi RAWG API
- **Deskripsi Singkat:** Aplikasi web dinamis berbasis Laravel 13 dan MySQL/MariaDB yang berfokus pada panel backend administrator untuk mengelola katalog game, genre, platform, moderasi ulasan/wishlist pengguna, serta sinkronisasi dan impor data game secara real-time dari RAWG Video Games Database API (pihak ke-3).
- **Framework & DBMS:** Laravel 13 + MySQL / MariaDB
- **API Pihak Ke-3:** RAWG Video Games Database API (`https://api.rawg.io/api`)
- **URL Hosting (Opsional):** `https://gameracks.up.railway.app`

---

## 2. Kesesuaian dengan Ketentuan Final Project

| Kategori | Ketentuan | Implementasi di GameRack |
| :--- | :--- | :--- |
| Umum | Framework Laravel dinamis (bukan CMS) | Dibangun menggunakan `laravel/framework` `^13.17` dengan pola MVC, Eloquent ORM, Blade, dan autentikasi berbasis session. |
| Umum | Prioritas sisi Backend / Administrator | Panel `/admin` menyediakan 7 modul pengelolaan: Dashboard, Katalog Game (+ Impor RAWG), Genre, Platform, Moderasi Wishlist & Ulasan, Pengguna & Role, serta Pengaturan Situs & Uji API. |
| Umum | DBMS MySQL / MariaDB | 10 tabel relasional dirancang lewat 9 file migrasi Laravel, dikonfigurasi ke `DB_CONNECTION=mysql` (`katalog_game_rawg`) di lokal dan service MySQL di Railway. |
| Umum | Hosting & Domain (*Nilai tambah*) | Sudah dideploy online di Railway (`gameracks.up.railway.app`) dengan konfigurasi HTTPS dan proxy. |
| Teknis | Minimal 5 halaman web + CRUD | Memiliki **14 halaman aktif** (6 publik/user + 8 backend admin) dengan operasi CRUD penuh dan saling terhubung. |
| Teknis | Integrasi API pihak ke-3 | Terintegrasi dengan **RAWG API** melalui `App\Services\RawgApiService` (pencarian, eksplorasi, impor satu klik, sinkronisasi game populer, dan uji koneksi). |
| Teknis | Frontend HTML/CSS / Framework | Menggunakan Blade (HTML), Tailwind CSS v4, dan custom stylesheet (`public/css/macos27.css`) bertema Light Mode responsif. |

---

## 3. Observasi Kebutuhan Pengguna (Nilai Tambah Poin A.11)

Untuk mendukung nilai tambah observasi langsung saat presentasi, berikut ringkasan permasalahan nyata yang sering ditemui pada komunitas gamer (PC, PlayStation, Xbox, Nintendo Switch) dan bagaimana GameRack menjawabnya:

1. **Fragmentasi Wishlist Lintas Platform:** Gamer yang bermain di lebih dari satu ekosistem (misalnya Steam di PC, PlayStation Store, dan Nintendo eShop) kesulitan melacak daftar game incaran dalam satu tempat karena setiap toko digital hanya menyimpan wishlist masing-masing.
2. **Kurangnya Pengelolaan Prioritas & Anggaran:** Wishlist bawaan toko game umumnya tidak memiliki field khusus untuk mencatat **prioritas main** (*Tinggi/Sedang/Rendah*), **status progres** (*Ingin Dimainkan, Sedang Dimainkan, Tamat, Ditunda*), **target harga**, maupun catatan pribadi.
3. **Hambatan Bahasa pada Katalog Global:** Basis data game internasional seperti RAWG menyediakan deskripsi dalam bahasa Inggris. GameRack menambahkan fitur **Auto-Translate Bahasa Indonesia** (`TranslationService`) dengan caching di database agar deskripsi lebih mudah dipahami pengguna Indonesia, lengkap dengan tombol alih bahasa `Indonesia | English`.
4. **Kebutuhan Kurasi Administrator:** Pengelola komunitas/katalog membutuhkan panel backend yang bisa menarik data game dari API eksternal secara cepat tanpa input manual berulang, namun tetap memiliki kendali penuh untuk mengedit metadata, menandai game unggulan (*featured*), dan memoderasi ulasan anggota.

---

## 4. Arsitektur Sistem & Penjelasan Kode

### A. Pola MVC & Struktur Utama
- **Routes (`routes/web.php`):** Memisahkan rute secara jelas menjadi 3 zona:
  1. **Publik:** `/`, `/games/{game:slug}`, `/explore-rawg`
  2. **Pengguna Terautentikasi (`middleware('auth')`):** `/wishlist` (CRUD) dan `/games/{game:slug}/reviews` (CRUD)
  3. **Backend Administrator (`prefix('admin')`, `middleware(['auth', 'admin'])`):** `/admin`, `/admin/games`, `/admin/genres`, `/admin/platforms`, `/admin/moderation`, `/admin/users`, `/admin/settings`
- **Middleware Keamanan (`app/Http/Middleware/EnsureUserIsAdmin.php`):**
  Didaftarkan dengan alias `'admin'` di `bootstrap/app.php`. Setiap permintaan ke `/admin/*` diperiksa apakah pengguna sudah login dan memiliki `isAdmin() === true`. Jika bukan admin, sistem langsung mengembalikan HTTP `403 Forbidden (Akses khusus Administrator)`.

### B. Alur Integrasi API Pihak Ke-3 (`App\Services\RawgApiService`)
1. **Resolusi API Key (`getApiKey()`):** Mengambil `rawg_api_key` dari tabel `settings` di database terlebih dahulu (agar admin bisa menggantinya langsung dari panel `/admin/settings`), lalu fallback ke `.env` (`RAWG_API_KEY`).
2. **Uji Koneksi (`testConnection()`):** Mengirim request `GET /games?page_size=1` ke `https://api.rawg.io/api` dan menampilkan total arsip game yang tersedia sebagai validasi koneksi live.
3. **Pencarian & Caching (`searchGames()`):** Mengirim parameter filter (`search`, `genres`, `ordering`, `page`) dengan caching Laravel selama 15 menit (`Cache::remember`) untuk menghemat kuota API dan mempercepat respons. Jika API bermasalah, tersedia fallback preview agar halaman tidak error.
4. **Impor ke Katalog Lokal (`importGameByRawgId()`):** Mengambil detail game dan screenshot dari RAWG, menyimpannya ke tabel `games` lewat `updateOrCreate` berdasarkan `rawg_id`, menyinkronkan relasi `genres` dan `platforms` secara otomatis, mencatat riwayat ke `api_sync_logs`, lalu memicu terjemahan Bahasa Indonesia lewat `TranslationService`.
5. **Sinkronisasi Otomatis (`syncPopularGamesForYear()` & `enrichGameIfNeeded()`):** Mengisi katalog awal dengan game populer dan melengkapi metadata (developer, publisher, deskripsi) saat halaman detail dibuka.

---

## 5. Perancangan Database MySQL / MariaDB

Database `katalog_game_rawg` terdiri dari **10 tabel relasional utama** (di luar tabel sistem Laravel seperti `sessions`, `cache`, `jobs`):

1. **`users`** — Menyimpan data akun, email, password (bcrypt), `role` (`admin` / `user`), dan profil pengguna.
2. **`games`** — Menyimpan katalog game (`rawg_id`, `title`, `slug`, `summary`, `description`, `summary_id`, `description_id`, `cover_image`, `release_date`, `metacritic`, `rating`, `playtime`, `developer`, `publisher`, `screenshots`, `is_featured`, `is_published`, `source`, `created_by`).
3. **`genres`** — Master data genre (`rawg_id`, `name`, `slug`, `color`, `description`).
4. **`platforms`** — Master data platform (`rawg_id`, `name`, `slug`, `manufacturer`).
5. **`game_genre`** *(Pivot Many-to-Many)* — Menghubungkan `games.id` ↔ `genres.id` (`cascadeOnDelete`).
6. **`game_platform`** *(Pivot Many-to-Many)* — Menghubungkan `games.id` ↔ `platforms.id` (`cascadeOnDelete`).
7. **`wishlists`** — Menyimpan daftar incaran tiap user (`user_id`, `game_id`, `status`, `priority`, `target_price`, `notes`) dengan constraint `unique(user_id, game_id)`.
8. **`reviews`** — Menyimpan ulasan dan rating bintang (`user_id`, `game_id`, `rating`, `comment`, `is_approved`) dengan constraint `unique(user_id, game_id)`.
9. **`settings`** — Menyimpan konfigurasi dinamis situs (`key`, `value`), termasuk nama situs dan `rawg_api_key`.
10. **`api_sync_logs`** — Audit trail setiap proses sinkronisasi/impor dari RAWG API (`user_id`, `endpoint`, `query`, `imported_count`, `status`, `message`).

### Ringkasan Relasi Antar-Tabel
- `User` **1 : N** `Wishlist` dan `Review`
- `User` **1 : N** `Game` (melalui `created_by`) dan `ApiSyncLog`
- `Game` **N : M** `Genre` (melalui tabel pivot `game_genre`)
- `Game` **N : M** `Platform` (melalui tabel pivot `game_platform`)
- `Game` **1 : N** `Wishlist` dan `Review`

---

## 6. Daftar 14 Halaman Web & Cakupan CRUD

### Sisi Publik & Pengguna (6 Halaman)
1. **Katalog Game (`/`)** — Pencarian, filter genre/platform, pengurutan, pagination.
2. **Detail Game (`/games/{slug}`)** — Metadata lengkap, toggle bahasa ID/EN, tambah ke wishlist, CRUD ulasan.
3. **Eksplorasi RAWG (`/explore-rawg`)** — Pencarian live RAWG API, simpan ke wishlist, atau impor ke katalog (admin).
4. **Wishlist Saya (`/wishlist`)** — CRUD lengkap wishlist (status, prioritas, target harga, catatan).
5. **Login (`/login`)** — Autentikasi session Laravel.
6. **Register (`/register`)** — Pendaftaran akun baru.

### Sisi Backend / Administrator (8 Halaman)
7. **Dashboard Admin (`/admin`)** — Ringkasan metrik katalog, pengguna, wishlist, dan log sinkronisasi API.
8. **Daftar Katalog Game (`/admin/games`)** — Pencarian, filter, hapus game, dan impor cepat via RAWG ID.
9. **Form Tambah & Edit Game (`/admin/games/create` & `/admin/games/{game}/edit`)** — Create & Update data game beserta relasi genre & platform.
10. **Kelola Genre (`/admin/genres`)** — CRUD genre & warna badge.
11. **Kelola Platform (`/admin/platforms`)** — CRUD platform & produsen.
12. **Moderasi Wishlist & Ulasan (`/admin/moderation`)** — Hapus wishlist bermasalah, tampilkan/sembunyikan (`toggle`) atau hapus ulasan.
13. **Kelola Pengguna (`/admin/users`)** — CRUD akun pengguna dan ubah peran (`admin` / `user`).
14. **Pengaturan Situs & API (`/admin/settings`)** — Ubah nama situs, simpan `RAWG_API_KEY`, dan uji koneksi live ke RAWG API.

---

## 7. Panduan Presentasi, Jobdesk & Antisipasi Pertanyaan Dosen

### Skenario Demo Presentasi (5–7 Menit)
1. **Pembukaan & Latar Belakang (1 menit):** Perkenalkan GameRack, masalah fragmentasi wishlist lintas platform (hasil observasi), dan teknologi (Laravel 13 + MySQL + RAWG API).
2. **Demo Sisi Publik & Pengguna (1,5 menit):**
   - Tunjukkan katalog (`/`), fitur cari & filter, lalu buka detail game (`/games/{slug}`) dan tunjukkan toggle bahasa `Indonesia | English`.
   - Login sebagai user (`user@gamevault.test`), tambahkan game ke **Wishlist**, ubah prioritas/catatan, dan kirim **Ulasan**.
3. **Demo Sisi Backend / Administrator — Fokus Utama (3 menit):**
   - Login sebagai admin (`admin@gamevault.test`), buka **Dashboard** (`/admin`).
   - Buka **Pengaturan API** (`/admin/settings`) → klik **Uji Koneksi RAWG API** untuk membuktikan koneksi pihak ke-3 aktif.
   - Buka **Eksplorasi RAWG** (`/explore-rawg`) → impor 1 game langsung ke database lokal → cek di **Kelola Game** (`/admin/games`), lalu demonstrasikan **Edit** dan **Hapus**.
   - Tunjukkan singkat **Kelola Genre**, **Kelola Platform**, **Moderasi** (toggle sembunyikan/tampilkan ulasan), dan **Kelola Pengguna**.
4. **Penutup (30 detik):** Tunjukkan bahwa aplikasi sudah live di Railway (`gameracks.up.railway.app`) dan lolos pengujian otomatis (`php artisan test`).

### Pembagian Jobdesk (Sesuaikan Jika Mandiri atau Berkelompok)
- **Jika dikerjakan mandiri:** Seluruh perancangan database, backend controller & middleware, integrasi RAWG API, frontend Blade/CSS, pengujian, dan deployment dikerjakan sendiri.
- **Jika berkelompok (sesuaikan nama anggota):**
  - *Backend & Database:* Migrasi 10 tabel MySQL, model Eloquent, middleware `admin`, dan CRUD controller admin.
  - *Integrasi API & Layanan:* `RawgApiService`, `TranslationService`, caching, dan `api_sync_logs`.
  - *Frontend & UX:* Layout responsif, `macos27.css`, komponen Blade, dan alur interaksi Wishlist/Ulasan.
  - *Testing, Deployment & Dokumentasi:* `GameVaultTest`, konfigurasi MySQL Railway, dan dokumentasi softcopy.

### Pertanyaan yang Sering Ditanyakan Dosen & Poin Jawabannya
1. **"Bagaimana cara membatasi agar user biasa tidak bisa masuk ke halaman admin?"**  
   → Menggunakan custom middleware `EnsureUserIsAdmin` (alias `admin` di `bootstrap/app.php`) yang memeriksa `$request->user()->isAdmin()` dan mengembalikan error `403` jika bukan admin.
2. **"Di mana letak integrasi API pihak ke-3 dan bagaimana cara kerjanya?"**  
   → Di `app/Services/RawgApiService.php` yang menghubungi endpoint `https://api.rawg.io/api/games` menggunakan Laravel `Http` client dengan cache 15 menit, mendukung pencarian live, uji koneksi, dan impor game ke tabel MySQL lokal beserta pencatatan di `api_sync_logs`.
3. **"Bagaimana relasi antara game, genre, dan platform di database?"**  
   → Relasi *Many-to-Many* menggunakan dua tabel pivot (`game_genre` dan `game_platform`) dengan foreign key `cascadeOnDelete`, sehingga satu game bisa memiliki banyak genre dan banyak platform sekaligus.
4. **"Kenapa tidak pakai CMS saja?"**  
   → Dengan Laravel, struktur tabel relasional, middleware role, log sinkronisasi API, dan mekanisme auto-translate ter-cache dapat dirancang penuh secara custom dan efisien.

---

## 8. Cara Menjalankan Lokal dengan MySQL (Sebelum Demo)

Jalankan skrip yang sudah disiapkan di Terminal Mac:

```bash
cd "/Users/mm/Downloads/Katalog Game dan Wishlist (RAWG API)"
bash setup_mysql.sh
php artisan serve
```

Untuk memverifikasi pengujian otomatis:

```bash
php artisan test --filter=GameVaultTest
```
