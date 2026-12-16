# MealMate — Food & Meal Planner

Final Project Pemrograman Berbasis Kerangka Kerja (PBKK). Aplikasi web untuk merencanakan menu makanan mingguan, menyusun daftar belanja, dan mencatat pengeluaran makan, lengkap dengan laporan PDF.

**Stack:** Laravel 13 · PHP 8.4 · MySQL/MariaDB · Bootstrap 5 · Chart.js · barryvdh/laravel-dompdf

## Pemenuhan ketentuan tugas

| Ketentuan | Implementasi |
|---|---|
| Framework Laravel | Laravel 13 (MVC: `app/Models`, `app/Http/Controllers`, `resources/views`) |
| CRUD (min. 2 modul) | Resep + bahan, Meal Plan, Daftar Belanja, Pengeluaran, Kategori (admin), Pengguna (admin) |
| Authentication | Login, register, logout (`AuthController`), rate limit login |
| Multi role (min. 2) | `admin` & `user`, middleware `role:admin`, policy kepemilikan data |
| Database MySQL | Migrasi di `database/migrations`, seeder data demo |
| Laporan PDF | Rencana menu & biaya (user), Rekap pengguna & Katalog resep (admin) |
| Dashboard statistik | Dashboard user & admin dengan kartu statistik dan grafik |
| Pencarian & filter | Resep, daftar belanja, pengeluaran, pengguna, kategori |
| Validasi input | Form Request + pesan validasi Bahasa Indonesia (`lang/id`) |
| Responsif | Bootstrap 5, sidebar jadi menu offcanvas di mobile |

### Fitur utama MealMate
- **CRUD menu makanan & resep**: bahan beserta harga, estimasi biaya otomatis, foto, langkah memasak, resep publik/pribadi (komunitas).
- **Meal planner mingguan**: sarapan, makan siang, makan malam, camilan selama 7 hari, porsi, dan tanda "sudah dimasak".
- **Daftar belanja**: dibuat otomatis dari bahan semua menu dalam seminggu (digabung dan disesuaikan porsi), bisa ditambah manual, dicentang saat dibeli, lalu dicatat jadi pengeluaran.
- **Pengeluaran**: kategori, filter tanggal, dan budget bulanan.
- **Laporan PDF**: rencana menu & biaya per periode.

## Menjalankan di lokal (XAMPP)

1. Jalankan **MySQL** dari XAMPP Control Panel, lalu buat database `mealmate`.
2. Di folder project:
   ```bash
   composer install
   cp .env.example .env        # sesuaikan DB_* bila perlu
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
3. Buka http://localhost:8000

### Akun demo
| Role | Email | Password |
|---|---|---|
| Admin | admin@mealmate.test | password |
| User | user@mealmate.test | password |

## Testing
Test memakai database MySQL `mealmate_test` (lihat `phpunit.xml`), jadi buat database itu dulu:
```bash
php artisan test
```

## Deploy ke VPS (ringkas)
Ubuntu + Nginx + PHP-FPM 8.3+ (ekstensi `mbstring xml curl zip mysql gd bcmath intl`) + MySQL + Composer:
```bash
git clone https://github.com/puspitawijayanti/mealmate.git /var/www/mealmate && cd /var/www/mealmate
composer install --no-dev --optimize-autoloader
cp .env.example .env   # APP_ENV=production, APP_DEBUG=false, APP_URL, DB_*
php artisan key:generate && php artisan migrate --seed --force && php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache
chown -R www-data:www-data storage bootstrap/cache
```
Arahkan `root` Nginx ke folder `public/`.
