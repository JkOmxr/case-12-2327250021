<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PemantauSistem;

/** Pemantauan resource & error aplikasi untuk admin. */
class StatusSistemController extends Controller
{
    public function index(PemantauSistem $pemantau)
    {
        return view('admin.status-sistem', [
            'pemeriksaan' => $pemantau->periksa(),
            'errorTerbaru' => $pemantau->errorTerbaru(),
            'info' => [
                'PHP' => PHP_VERSION,
                'Laravel' => app()->version(),
                'Lingkungan' => app()->environment(),
                'Zona waktu' => config('app.timezone'),
                'Waktu server' => now()->translatedFormat('d F Y, H:i:s'),
            ],
        ]);
    }
}
