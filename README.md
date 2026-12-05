# CampusCare

CampusCare adalah aplikasi web untuk membantu pengelolaan fasilitas kampus.

## Teknologi
- Laravel 13
- PHP 8.3+
- MySQL
- Tailwind CSS
- Vite

## Fitur
- Login dan registrasi
- Hak akses mahasiswa, petugas, dan admin
- CRUD data pengguna
- CRUD data lokasi

## Cara Menjalankan
1. Clone repository: `git clone https://github.com/dmraf512/campuscare-web.git`
2. Masuk ke folder project: `cd campuscare-web`
3. Install dependency: `composer install` dan `npm install`
4. Salin `.env.example` menjadi `.env`.
5. Buat database MySQL bernama `campuscare` dan sesuaikan konfigurasi `.env`.
6. Jalankan `php artisan key:generate`.
7. Jalankan `php artisan migrate --seed` pada database baru.
8. Jalankan `npm run build`.
9. Jalankan aplikasi dengan `php artisan serve`.

Buka http://127.0.0.1:8000

## Akun Pengujian
| Role | Email | Password |
|---|---|---|
| Admin | admin@campuscare.test | password |
| Petugas | petugas@campuscare.test | password |
| Mahasiswa | mahasiswa@campuscare.test | password |

Akun tersebut hanya untuk pengujian lokal.
