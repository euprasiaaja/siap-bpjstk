<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Setiap grup route per role: harus login, akun aktif, dan role sesuai.
            Route::middleware(['web', 'auth', 'aktif', 'role:peserta'])
                ->prefix('peserta')->name('peserta.')
                ->group(base_path('routes/peserta.php'));

            Route::middleware(['web', 'auth', 'aktif', 'role:admin'])
                ->prefix('admin')->name('admin.')
                ->group(base_path('routes/admin.php'));

            Route::middleware(['web', 'auth', 'aktif', 'role:pegawai'])
                ->prefix('pegawai')->name('pegawai.')
                ->group(base_path('routes/pegawai.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            SecurityHeaders::class,
        ]);

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'aktif' => EnsureUserIsActive::class,
        ]);

        // Tamu yang membuka halaman terproteksi diarahkan ke login;
        // user yang sudah login membuka /login diarahkan ke dashboard.
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, \Illuminate\Http\Request $request) {
            if ($e->getStatusCode() !== 419 || $request->expectsJson()) {
                return null;
            }

            if ($request->is('logout')) {
                return $request->user()
                    ? redirect()->route('dashboard')->with('status', 'Sesi halaman diperbarui. Silakan klik Keluar sekali lagi.')
                    : redirect()->route('home')->with('status', 'Anda telah keluar.');
            }

            $kembali = url()->previous();
            $tujuan = ($kembali && $kembali !== $request->fullUrl()) ? $kembali : route('home');

            return redirect($tujuan)
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('status', 'Sesi formulir telah kedaluwarsa. Silakan coba lagi.');
        });
    })->create();