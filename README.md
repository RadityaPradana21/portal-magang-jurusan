<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Deploy

Panduan ini untuk staging dan produksi. Perintah server tidak dijalankan sebagai bagian dari perubahan dokumentasi ini. Staging harus terpisah dari produksi dan dibatasi aksesnya. Pastikan `APP_DEBUG=false` di kedua lingkungan.

### Prasyarat server

- Siapkan server mengikuti [SOP rilis](docs/05-sop-perubahan-rilis.md), [SOP backup dan restore](docs/03-sop-backup-restore.md), serta baseline di `scripts/setup-server.sh`.
- `setup-server.sh` adalah skrip penyiapan awal host, bukan bagian dari setiap deploy aplikasi. Skrip mengubah firewall dan konfigurasi SSH serta menghapus database MariaDB bernama `test`; tinjau dampaknya dan jalankan hanya saat penyiapan host yang memang direncanakan.
- Pastikan PHP yang memenuhi `composer.json`, Composer, Git, Node.js, dan npm tersedia. `setup-server.sh` saat ini tidak memasang Composer, Node.js, atau npm.
- Buat database dan akun aplikasi dengan hak minimum. Gunakan akun terpisah `portal_migrate` hanya untuk migrasi; jangan gunakan `root` atau `portal_migrate` sebagai akun aplikasi.
- Siapkan `.env` di server dengan izin baca terbatas (misalnya pemilik `root`, grup `www-data`, mode `640`). Jangan commit atau menyalin `.env` ke repo.

Saat ini `.env.production.example` tidak tersedia di repo portal; template produksi yang ditinjau berada di repo `portal-infra-kit`. Sebelum deploy, pastikan template tersebut tersedia melalui proses tim yang aman. Jangan mengganti `.env` server dengan `.env.example` lokal tanpa meninjau konfigurasi produksi.

Variabel yang perlu ditetapkan pada `.env` server, tanpa nilai:

```text
APP_NAME
APP_ENV
APP_DEBUG
APP_URL
APP_KEY
LOG_CHANNEL
LOG_LEVEL
LOG_DAILY_DAYS
DB_CONNECTION
DB_HOST
DB_PORT
DB_DATABASE
DB_USERNAME
DB_PASSWORD
SESSION_DRIVER
SESSION_LIFETIME
SESSION_EXPIRE_ON_CLOSE
SESSION_SECURE_COOKIE
SESSION_HTTP_ONLY
SESSION_SAME_SITE
BCRYPT_ROUNDS
FILESYSTEM_DISK
CV_MAX_KB
```

`APP_KEY` harus dibuat dan dicadangkan di tempat aman di luar server; kehilangan atau menggantinya dapat membuat data terenkripsi tidak terbaca. Gunakan `DB_USERNAME=portal_app` dan kredensial akun aplikasi untuk operasi normal. Untuk migrasi, ubah sementara `DB_USERNAME` dan `DB_PASSWORD` ke kredensial `portal_migrate`, lalu segera pulihkan kredensial `portal_app` sebelum membangun cache konfigurasi.

### Langkah deploy

1. Pastikan perubahan sudah lolos CI dan diuji di staging. Untuk produksi, deploy hanya versi yang sudah dipromosikan ke `main` sesuai SOP rilis. Ambil backup database dan berkas CV sebelum rilis, lalu pastikan salinannya juga tersedia di lokasi terpisah dari server.
2. Masuk ke direktori aplikasi, lalu ambil branch yang telah disetujui. Untuk produksi:

   ```bash
   cd /var/www/portal
   git pull --ff-only origin main
   ```

   Untuk staging, gunakan branch staging yang disepakati tim (biasanya `develop`), bukan `main` secara otomatis.
3. Pasang dependensi PHP produksi:

   ```bash
   composer install --no-dev --optimize-autoloader --no-interaction
   ```

4. Pastikan `.env` berisi kredensial sementara `portal_migrate`, bersihkan cache konfigurasi lama, lalu jalankan migrasi:

   ```bash
   php artisan config:clear
   php artisan migrate --force
   ```

   Setelah migrasi berhasil, kembalikan `DB_USERNAME` dan `DB_PASSWORD` ke akun `portal_app`. Jangan biarkan kredensial migrasi menjadi kredensial runtime.
5. Siapkan dependensi frontend sesuai proses rilis tim, kemudian buat aset:

   ```bash
   npm run build
   ```

   Repo ini belum memiliki `package-lock.json`; `npm ci` belum dapat digunakan secara andal. Hindari memperbarui dependensi secara tidak terencana saat deploy.
6. Dengan `.env` sudah kembali menggunakan akun `portal_app`, bangun cache Laravel:

   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

7. Ganti `USER_DEPLOY` pada perintah berikut dengan nama akun deploy server. Pastikan proses PHP-FPM menjadi anggota grup `www-data`; jangan menggunakan izin `777`.

   ```bash
   sudo chown -R USER_DEPLOY:www-data storage bootstrap/cache
   sudo find storage bootstrap/cache -type d -exec chmod 2775 {} \;
   sudo find storage bootstrap/cache -type f -exec chmod 0664 {} \;
   ```

   Batasi juga izin `.env` seperti dijelaskan pada prasyarat.
8. Lakukan smoke test: buka aplikasi melalui HTTPS, uji login sesuai role, buka daftar lowongan, dan uji unggah/unduh CV dengan data uji. Jalankan `scripts/verify-hardening.sh` pada server dengan domain yang benar dan selesaikan semua hasil `FAIL`; simpan bukti sesuai SOP.
9. Jika rilis gagal, ikuti prosedur rollback dan restore di SOP. Jangan menghapus backup sebelum pemulihan diverifikasi.
