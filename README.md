# Kelapa-Segerr

Website e-business Kelapa Seger berbasis Laravel.

## Fitur

- Landing page usaha sesuai ketentuan praktik E-Business.
- Rak produk, foto produk, harga, profil pengelola, QRIS, lokasi, dan kontak.
- Keranjang belanja tanpa login.
- Checkout wajib login pembeli.
- Checkout terhubung ke WhatsApp bisnis.
- Dashboard admin untuk pesanan, produk, dan database konsumen.

## Akun Demo

Admin:

- Email: `admin@kelapaseger.test`
- Password: `admin12345`

Pembeli demo:

- Email: `pelanggan@kelapaseger.test`
- Password: `user12345`

## Menjalankan Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Lalu buka `http://127.0.0.1:8000`.

## Deploy ke Vercel

Project ini memakai PHP community runtime `vercel-php`, karena PHP bukan runtime resmi bawaan Vercel. Database tetap MySQL.

1. Buat database MySQL online, misalnya di Aiven, Railway, PlanetScale, Clever Cloud, atau provider hosting MySQL lain.
2. Import project GitHub ini di Vercel.
3. Di Vercel buka Project Settings -> Environment Variables.
4. Masukkan semua variabel dari `.env.vercel.example`, lalu ganti nilai database dan `APP_URL`.
5. Untuk `APP_KEY`, jalankan lokal:

```bash
php artisan key:generate --show
```

6. Redeploy project di Vercel setelah environment variable selesai diisi.
7. Jalankan migration dan seed ke database MySQL production dari komputer lokal:

```bash
php artisan migrate --seed --force
```

Pastikan `.env` lokal sudah berisi koneksi MySQL production sebelum menjalankan migration production.
