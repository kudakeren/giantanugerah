# Giant Anugerah — company profile

Laravel 12 · PHP 8.2+ · MySQL 8 (SQLite untuk dev/tes) · Blade + CSS/JS polos (tanpa Node saat deploy).
Situs dwibahasa (`/id`, `/en`), tema terang/gelap, CMS admin tunggal, dan daftar kebutuhan (RFQ) multi-produk.

## Menjalankan
```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed      # kata sandi admin acak dicetak sekali (atau isi ADMIN_EMAIL/ADMIN_PASSWORD)
php artisan storage:link
php -S 127.0.0.1:8000 -t public
php artisan test
```
Admin: `/admin` (login). Isi alamat, telepon, WhatsApp, dan foto di **Pengaturan**; semua konten saat ini placeholder.

## Deploy
- Web root diarahkan ke `public/`; PHP-FPM 8.2+ dengan ekstensi GD, mbstring, intl, pdo_mysql.
- `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, set `TRUSTED_PROXIES` bila di belakang proxy.
- `php artisan config:cache route:cache view:cache`; `storage/` dan `bootstrap/cache/` harus dapat ditulis.
- Pastikan HTTPS aktif (HSTS dikirim otomatis di produksi).

## Keamanan
- Query hanya lewat Eloquent/query builder berparameter (tanpa SQL mentah); `$fillable` eksplisit.
- CSP ketat (`default-src 'self'`, tanpa inline script/style), X-Frame-Options, nosniff, Referrer/Permissions-Policy, HSTS.
- Semua output di-escape Blade; markdown artikel memblokir HTML mentah dan tautan `javascript:`.
- CSRF di semua form, honeypot + rate limit pada formulir penawaran, rate limit login (per email+IP), regenerasi sesi.
- Unggahan gambar: hanya JPEG/PNG/WebP, divalidasi isi file, di-encode ulang (metadata dibuang), nama acak; SVG ditolak.
- Ekspor CSV menetralkan formula (`= + - @`). IP pengunjung disimpan sebagai hash HMAC.
