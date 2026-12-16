# Seduh

Aplikasi e-commerce mini perlengkapan kopi dan dashboard admin berbasis Laravel, Livewire, Alpine.js, dan Tailwind CSS.

## Prasyarat

- PHP 8.3+ (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `gd`, `intl`, `zip`)
- Composer 2.x
- Node.js & npm
- MySQL 8.0+ / MariaDB

## Instalasi Lokal

1. Salin file environment dan sesuaikan kredensial database MySQL Anda:

   ```bash
   cp .env.example .env
   ```

2. Pasang dependensi PHP dan JavaScript:

   ```bash
   composer install
   npm install
   ```

3. Generate application key, jalankan migrasi database, dan buat symlink storage:

   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan storage:link
   ```

4. Bangun aset frontend:

   ```bash
   npm run build
   ```

## Menjalankan Aplikasi

Jalankan server Laravel dan Vite dev server secara bersamaan di dua terminal:

```bash
php artisan serve
```

```bash
npm run dev
```

Lalu buka `http://127.0.0.1:8000` di browser.

## Pengujian & Kualitas Kode

```bash
php artisan test
./vendor/bin/pint --test
```
