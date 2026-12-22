#!/usr/bin/env bash
set -euo pipefail

echo "=== Setup MySQL Lokal untuk GameRack ==="

export PATH="/opt/homebrew/bin:/usr/local/bin:$PATH"

echo "1. Menyalakan layanan MySQL (Homebrew)..."
brew services start mysql || /opt/homebrew/opt/mysql/support-files/mysql.server start

echo "2. Menunggu MySQL siap menerima koneksi di port 3306..."
for i in {1..15}; do
  if mysql -u root -e "SELECT 1;" >/dev/null 2>&1; then
    break
  fi
  sleep 1
done

echo "3. Membuat database 'katalog_game_rawg' (jika belum ada)..."
mysql -u root -e "CREATE DATABASE IF NOT EXISTS katalog_game_rawg CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

echo "4. Membersihkan cache konfigurasi dan menjalankan migrasi + seeder..."
php artisan config:clear
php artisan migrate:fresh --seed

echo "5. Memverifikasi daftar tabel di MySQL..."
mysql -u root -D katalog_game_rawg -e "SHOW TABLES;"

echo "=== Selesai! Jalankan 'php artisan serve' lalu buka localhost port 8000 di browser ==="
