<?php

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias middleware untuk otorisasi
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureRole::class,
            'akun.diterima' => \App\Http\Middleware\EnsureAkunDiterima::class,
        ]);

        // Pengguna yang sudah login lalu membuka /login atau /register diarahkan ke dashboard-nya
        $middleware->redirectUsersTo(fn (Request $request) => $request->user()?->isAdmin()
            ? route('admin.dashboard')
            : route('pembeli.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // 1) Catat setiap error ke storage/logs/alert-YYYY-MM-DD.log
        //    (ditampilkan di halaman Admin > Status Sistem)
        $exceptions->report(function (Throwable $e) {
            try {
                Log::channel('alert')->error(class_basename($e).': '.$e->getMessage(), [
                    'url' => request()->fullUrl(),
                    'file' => $e->getFile().':'.$e->getLine(),
                ]);
            } catch (Throwable) {
                // jangan sampai pencatatan log membuat error baru
            }
        });

        // 2) Database mati / tidak bisa diakses -> tampilkan halaman alert khusus
        $exceptions->render(function (QueryException|PDOException $e, Request $request) {
            $pesan = $e->getMessage();
            $gagalKoneksi = collect(['[2002]', '[1045]', '[1049]', '[2006]', 'Connection refused', 'Unknown database', 'server has gone away'])
                ->contains(fn ($kata) => str_contains($pesan, $kata));

            if ($gagalKoneksi) {
                return $request->expectsJson()
                    ? response()->json(['message' => 'Database tidak dapat diakses.'], 503)
                    : response()->view('errors.database', [], 503);
            }

            // Error query lain: di mode produksi kembalikan ke form dengan alert
            if (! config('app.debug') && ! $request->expectsJson() && $request->method() !== 'GET') {
                return back()->withInput()->with('error', 'Data gagal disimpan karena gangguan database. Coba lagi beberapa saat lagi.');
            }
        });

        // 3) File upload melebihi post_max_size PHP
        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            return back()->with('error', 'Ukuran file terlalu besar. Maksimal 2 MB per gambar.');
        });
    })->create();
