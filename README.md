## php artisan make:model KategoriAset -mcr
## php artisan make:model Lokasi -mcr
## php artisan make:model Aset -mcr
## php artisan make:model MutasiAset -mcr

## php artisan make:seeder UserSeeder
## php artisan db:seed
## php artisan migrate:fresh --seed

## php artisan make:middleware CheckRole
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek apakah user sudah login dan rolenya ada di daftar yang diizinkan
        if (!Auth::check() || !in_array(Auth::user()->role, $roles)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}

## bootstrap/app.php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckRole;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Daftarkan alias middleware role di sini
        $middleware->alias([
            'role' => CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

## UserSeeder
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sistemaset.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Akun Operator
        User::create([
            'name' => 'Operator Aset',
            'email' => 'operator@sistemaset.com',
            'password' => Hash::make('password'),
            'role' => 'operator',
        ]);

        // 3. Akun Viewer
        User::create([
            'name' => 'Pengguna Viewer',
            'email' => 'viewer@sistemaset.com',
            'password' => Hash::make('password'),
            'role' => 'viewer',
        ]);
    }
}

## DatabaseSeeder
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil UserSeeder di sini
        $this->call([
            UserSeeder::class,
        ]);
    }
}
