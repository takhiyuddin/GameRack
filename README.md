# GameVault — Katalog Game & Wishlist (RAWG API)

Final Project Mata Kuliah **Pemrograman Web Lanjut** (Dosen: Irma Rofni Wulandari, S.Pd., M.Eng.) dibangun menggunakan **Framework Laravel**, **MySQL / MariaDB**, integrasi pihak ketiga **RAWG Video Games Database API**, serta desain antarmuka **macOS 27 UI Kit (Apple Design Resources — Light Mode Liquid Glass)**.

## Fitur Utama

### Sisi Publik & Pengguna (Frontend + CRUD)
1. **Katalog Game (`/`)**: Pencarian, filter berdasarkan Genre dan Platform, pengurutan (Unggulan, Metacritic, Rating, Terbaru, Populer), serta Hero Banner unggulan.
2. **Detail Game (`/games/{slug}`)**: Informasi lengkap (developer, publisher, skor Metacritic, rating, platform, genre), pengelolaan status Wishlist, dan **CRUD Ulasan Pengguna**.
3. **Wishlist Saya (`/wishlist`)**: Pengelolaan daftar game incaran dengan status (*Ingin Dimainkan*, *Sedang Dimainkan*, *Tamat*, *Ditunda*), prioritas (*Tinggi/Sedang/Rendah*), target harga, dan catatan pribadi (**Create, Read, Update, Delete**).
4. **Eksplorasi RAWG API (`/explore-rawg`)**: Pencarian langsung ke endpoint RAWG API (`/api/games`), dilengkapi tombol simpan ke Wishlist atau **Impor ke Katalog Lokal** satu klik untuk Administrator.
5. **Autentikasi (`/login`, `/register`)**: Sistem login dan registrasi berbasis session Laravel dengan pemisahan peran (`admin` dan `user`).

### Sisi Backend / Administrator (Prioritas Penilaian)
6. **Dashboard Admin (`/admin`)**: Statistik real-time katalog, wishlist, genre, platform, pengguna, game terpopuler, dan log sinkronisasi RAWG API.
7. **Kelola Katalog Game (`/admin/games`)**: CRUD lengkap (Tambah, Edit, Hapus, Publikasi, Unggulan) + Impor cepat berdasarkan RAWG ID.
8. **Kelola Genre (`/admin/genres`)**: CRUD kategori genre dan warna aksen.
9. **Kelola Platform (`/admin/platforms`)**: CRUD platform dan produsen perangkat.
10. **Moderasi Wishlist & Ulasan (`/admin/moderation`)**: Pemantauan wishlist seluruh anggota serta tampilkan/sembunyikan/hapus ulasan.
11. **Kelola Pengguna (`/admin/users`)**: CRUD akun pengguna dan pengaturan peran Administrator/Anggota.
12. **Pengaturan & RAWG API (`/admin/settings`)**: Konfigurasi RAWG API Key secara dinamis + tombol **Uji Koneksi RAWG API**.

## Akun Demo Bawaan
- **Administrator**: `admin@gamevault.test` / `admin12345`
- **Pengguna Biasa**: `user@gamevault.test` / `user12345`

## Cara Menjalankan dengan MySQL / MariaDB (XAMPP atau Homebrew)

1. Jalankan layanan **MySQL / MariaDB** (melalui XAMPP Control Panel atau `brew services start mysql`).
2. Buat database baru bernama `katalog_game_rawg` di phpMyAdmin atau terminal MySQL:
   ```sql
   CREATE DATABASE katalog_game_rawg CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Sesuaikan konfigurasi database di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=katalog_game_rawg
   DB_USERNAME=root
   DB_PASSWORD=

   RAWG_API_KEY=isi_api_key_rawg_anda
   ```
4. Jalankan migrasi dan seeder data awal:
   ```bash
   php artisan migrate:fresh --seed
   ```
5. Jalankan server pengembangan Laravel:
   ```bash
   php artisan serve
   ```
6. Buka `localhost:8000` di browser.

## Mengaktifkan Live RAWG API
1. Daftar gratis di situs resmi RAWG (`rawg.io/apidocs`) untuk mendapatkan API Key.
2. Masuk sebagai Administrator (`admin@gamevault.test` / `admin12345`), buka menu **Pengaturan API** (`/admin/settings`), tempelkan API Key Anda, lalu klik **Simpan Pengaturan** dan **Uji Koneksi RAWG API**.
