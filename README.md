# GameRack — Katalog Game & Wishlist (RAWG API)

Final Project Mata Kuliah **Pemrograman Web Lanjut** (Kelas **S1SI02**, Dosen: Irma Rofni Wulandari, S.Pd., M.Eng.) yang dibangun menggunakan **Laravel 13 (PHP 8.4)**, **MySQL / MariaDB**, integrasi pihak ketiga **RAWG Video Games Database API**, serta desain antarmuka **Light Mode** yang memadukan **macOS 27 UI Kit**, **HeroUI Pro Sidebar**, dan **Hugeicons Stroke Rounded**.

- **Live Deployment (Railway):** `gameracks.up.railway.app`

---

## Tim Pengembang (Kelas S1SI02)

| Nama | NIM | Kelas | Pembagian Tugas |
| :--- | :--- | :--- | :--- |
| Taqiyuddin 'Afif | 25.12.3506 | S1SI02 | Registrasi, Login, dan Database |
| Wiranata | 25.12.3508 | S1SI02 | Katalog dan Detail Game |
| Arif Priambudi | 25.12.3527 | S1SI02 | Beranda dan RAWG API |
| Nanda Gustika | 25.12.3497 | S1SI02 | Wishlist dan Profil |
| Syifa Eka Pratiwi | 25.12.3535 | S1SI02 | Tentang Kami dan Desain Tampilan |

## Referensi Proyek

- **RAWG Video Games Database:** [https://rawg.io](https://rawg.io)
- **Backloggd:** [https://backloggd.com](https://backloggd.com)
- **Steam Store:** [https://store.steampowered.com](https://store.steampowered.com)

---

## Fitur Utama

### Sisi Publik & Pengguna (Frontend + CRUD)
1. **Beranda (`/`)**:
   - Hero Banner sorotan game utama, ringkasan statistik katalog, eksplorasi cepat berdasarkan genre, daftar game pilihan/populer, rilis terbaru, serta tautan langsung ke RAWG API.
2. **Katalog Game (`/katalog`)**:
   - Pencarian cepat (ikon pencarian expandable di mobile), filter berdasarkan **Genre** dan **Platform**, serta pengurutan (**Unggulan**, **Metacritic**, **Rating**, **Terbaru**, **Populer**) dengan paginasi.
3. **Detail Game (`/games/{slug}`)**:
   - Informasi lengkap (developer, publisher, tanggal rilis, skor Metacritic, rating bintang fraksional, estimasi playtime, platform, dan genre).
   - **Auto-Translate Default Bahasa Indonesia** dengan cache database (`summary_id` & `description_id`) dan tombol toggle **`Indonesia | English`** untuk game yang berasal dari RAWG API.
   - Pengelolaan status Wishlist dan **CRUD Ulasan Pengguna**.
4. **Wishlist Saya (`/wishlist`)**: Pengelolaan daftar game incaran dengan status (*Ingin Dimainkan*, *Sedang Dimainkan*, *Tamat*, *Ditunda*), prioritas (*Tinggi/Sedang/Rendah*), target harga, dan catatan pribadi (**Create, Read, Update, Delete**).
5. **Profil Saya (`/profile`)**: Pengelolaan informasi akun (nama, email, bio, warna avatar), perubahan kata sandi, serta ringkasan statistik wishlist dan ulasan pribadi.
6. **Eksplorasi RAWG API (`/explore-rawg`)**: Pencarian langsung ke endpoint RAWG API (`/api/games`), dilengkapi tombol simpan ke Wishlist atau **Impor ke Katalog Lokal** satu klik untuk Administrator.
7. **Autentikasi (`/login`, `/register`)**: Sistem login dan registrasi berbasis session Laravel dengan pemisahan peran (`admin` dan `user`).
8. **Tentang Kami (`/tentang-kami`)**: Informasi proyek, daftar anggota kelompok S1SI02 beserta pembagian tugas, daftar halaman aplikasi, dan referensi pengembangan.

### Sisi Backend / Administrator (Prioritas Penilaian)
9. **Dashboard Admin (`/admin`)**: Statistik real-time katalog, wishlist, genre, platform, pengguna, game terpopuler, dan log sinkronisasi RAWG API.
10. **Kelola Katalog Game (`/admin/games`)**: CRUD lengkap (Tambah, Edit, Hapus, Publikasi, Unggulan) + Impor cepat berdasarkan RAWG ID.
11. **Kelola Genre (`/admin/genres`)**: CRUD kategori genre dan warna aksen.
12. **Kelola Platform (`/admin/platforms`)**: CRUD platform dan produsen perangkat.
13. **Moderasi Wishlist & Ulasan (`/admin/moderation`)**: Pemantauan wishlist seluruh anggota serta tampilkan/sembunyikan/hapus ulasan.
14. **Kelola Pengguna (`/admin/users`)**: CRUD akun pengguna dan pengaturan peran Administrator/Anggota.
15. **Pengaturan & RAWG API (`/admin/settings`)**: Konfigurasi nama situs (`GameRack`) dan RAWG API Key secara dinamis + tombol **Uji Koneksi RAWG API**.

---

## Teknologi & Arsitektur

- **Backend:** Laravel 13, PHP 8.4, Eloquent ORM
- **Database:** MySQL / MariaDB (10 tabel relasional: `users`, `games`, `genres`, `platforms`, `game_genre`, `game_platform`, `wishlists`, `reviews`, `settings`, `api_sync_logs`)
- **Frontend:** Blade Templates, Custom CSS (`public/css/macos27.css`), HeroUI Pro Light Mode Sidebar, macOS 27 Light Mode Cards & Controls, Responsive Mobile Layout
- **Layanan Terintegrasi:**
  - `App\Services\RawgApiService` — sinkronisasi, pencarian, impor, dan pengayaan detail game dari RAWG API
  - `App\Services\TranslationService` — terjemahan otomatis deskripsi RAWG ke Bahasa Indonesia (default) + cache di database

---

## Akun Demo Bawaan

| Peran | Nama | Email | Password |
| :--- | :--- | :--- | :--- |
| Administrator | Administrator GameRack | `admin@gamevault.test` | `admin12345` |
| Pengguna | Raka Pratama | `user@gamevault.test` | `user12345` |
| Pengguna | Nadia Kusuma | `nadia@gamevault.test` | `user12345` |

---

## Cara Menjalankan Secara Lokal (MySQL / MariaDB)

1. Instal dependensi PHP:
   ```bash
   composer install
   ```
2. Jalankan layanan **MySQL / MariaDB** (melalui XAMPP Control Panel atau `brew services start mysql`), lalu buat database `katalog_game_rawg`:
   ```sql
   CREATE DATABASE katalog_game_rawg CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Salin `.env.example` menjadi `.env` (jika belum ada), lalu sesuaikan konfigurasi:
   ```env
   APP_NAME=GameRack

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=katalog_game_rawg
   DB_USERNAME=root
   DB_PASSWORD=

   RAWG_API_KEY=isi_api_key_rawg_anda
   ```
4. Generate application key, lalu jalankan migrasi dan seeder data awal:
   ```bash
   php artisan key:generate
   php artisan migrate:fresh --seed
   ```
5. Jalankan server pengembangan Laravel:
   ```bash
   php artisan serve
   ```
6. Buka `localhost:8000` di browser.

---

## Mengaktifkan Live RAWG API

1. Daftar gratis di `rawg.io/apidocs` untuk mendapatkan API Key.
2. Tempelkan API Key pada `RAWG_API_KEY` di `.env` (atau tab **Variables** di Railway), atau masuk sebagai Administrator → **Pengaturan API** (`/admin/settings`) → simpan API Key → klik **Uji Koneksi RAWG API**.

---

## Deploy ke Railway

Proyek ini sudah dikonfigurasi untuk deployment di **Railway** (termasuk `trustProxies(at: '*')` di `bootstrap/app.php` dan pemaksaan skema HTTPS di `AppServiceProvider.php`):

1. Hubungkan repositori GitHub ke project Railway dan tambahkan service **MySQL**.
2. Atur **Variables** pada service aplikasi Laravel:
   - `APP_NAME=GameRack`
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_KEY=<hasil php artisan key:generate --show>`
   - `APP_URL=<URL HTTPS domain Railway Anda, misal gameracks.up.railway.app>`
   - `DB_CONNECTION=mysql` serta `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` yang merujuk ke service MySQL Railway
   - `RAWG_API_KEY=<API key RAWG Anda>`
3. Pada **Settings → Deploy → Pre-Deploy Command**:
   - Deploy pertama kali: `php artisan migrate --seed --force`
   - Deploy selanjutnya: `php artisan migrate --force`

---

## Pengujian Otomatis

Jalankan feature test untuk memverifikasi halaman publik, pembatasan akses admin, CRUD wishlist/ulasan, dan seluruh panel backend:

```bash
php artisan test --filter=GameVaultTest
```
