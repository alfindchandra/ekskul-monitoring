<?php
// File: app/Http/Middleware/AdminMiddleware.php
// Jalankan: php artisan make:middleware AdminMiddleware
// Daftarkan di app/Http/Kernel.php atau bootstrap/app.php (Laravel 11)

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        abort(403, 'Unauthorized action.');
    }
}

// Untuk Laravel 11, tambahkan di bootstrap/app.php:
// ->withMiddleware(function (Middleware $middleware) {
//     $middleware->alias([
//         'admin' => \App\Http\Middleware\AdminMiddleware::class,
//     ]);
// })