<?php

namespace App\Providers;

use App\Models\Pembayaran;
use App\Models\Pembelian;
use App\Models\User;
use App\Services\PemantauSistem;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PemantauSistem::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Carbon::setLocale(config('app.locale')); // nama hari & bulan dalam Bahasa Indonesia

        // Data yang selalu dibutuhkan layout admin: jumlah antrean verifikasi + banner masalah sistem
        View::composer('layouts.admin', function ($view) {
            $view->with('antrean', [
                'akun' => User::where('role', 'pembeli')->where('status_akun', 'menunggu')->count(),
                'pembelian' => Pembelian::where('status', 'menunggu_verifikasi')->count(),
                'pembayaran' => Pembayaran::where('status', 'menunggu')->count(),
            ]);
            $view->with('masalahSistem', app(PemantauSistem::class)->ringkasMasalah());
        });
    }
}
