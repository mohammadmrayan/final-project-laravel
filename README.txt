SMARTMEAL (Laravel + Bootstrap + MySQL) — COMPLETE PATCH
========================================================

Use with XAMPP (Apache + MySQL). Steps:

1) Create Laravel project in htdocs:
   composer create-project laravel/laravel smartmeal
   cd smartmeal

2) Install Breeze (auth) and build:
   composer require laravel/breeze --dev
   php artisan breeze:install blade
   npm install
   npm run build

3) Configure .env for MySQL (phpMyAdmin):
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=smartmeal_db
   DB_USERNAME=root
   DB_PASSWORD=

   Create database "smartmeal_db" in phpMyAdmin first.

4) Copy EVERYTHING from this ZIP (app/, database/, resources/, routes/, README.txt) into your project folder and REPLACE when asked.

5) Register admin middleware in app/Http/Kernel.php in $routeMiddleware:
   'admin' => \App\Http\Middleware\IsAdmin::class,

6) Run:
   php artisan migrate --seed
   php artisan serve

Admin Login:
- Email: admin@smartmeal.test
- Password: password

Pages:
- /                      Home + Restaurants
- /restaurants/{id}      Menu items
- /cart                  Cart (session-based)
- /orders                My orders
- /admin/...             Admin CRUD for restaurants/meals (admin only)
