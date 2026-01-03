# Models
php artisan make:model Kriteria -m
php artisan make:model Alternatif -m
php artisan make:model Penilaian -m
php artisan make:model Hasil -m

# Seeders
php artisan make:seeder KriteriaSeeder
php artisan make:seeder AlternatifSeeder

# Middleware
php artisan make:middleware AdminMiddleware

# Controllers
php artisan make:controller AuthController
php artisan make:controller AdminController
php artisan make:controller UserController

# Jalankan migration
php artisan migrate

# Jalankan seeder
php artisan db:seed

# Daftarkan Middleware
Edit file app/Http/Kernel.php, tambahkan di array $routeMiddleware:
phpprotected $routeMiddleware = [
    // ... middleware lainnya
    'admin' => \App\Http\Middleware\AdminMiddleware::class,
];


# Buat database di MySQL:
CREATE DATABASE food_recommendation; (buka di php my admin, pilih yan my sql)

# Jalankan migration
php artisan migrate

# Jalankan seeder
php artisan db:seed


