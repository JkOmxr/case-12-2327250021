<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Konser;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $pembelianTerbaru = $user->pembelians()->with('konser')->latest()->take(4)->get();
        $pengumuman = Pengumuman::latest()->take(3)->get();
        $konserTersedia = Konser::tersedia()->denganTiketTerpakai()->orderBy('waktu_mulai')->take(3)->get();

        $ringkasan = [
            'aktif' => $user->pembelians()->whereIn('status', ['menunggu_verifikasi', 'menunggu_pembayaran', 'verifikasi_pembayaran'])->count(),
            'perlu_bayar' => $user->pembelians()->where('status', 'menunggu_pembayaran')->count(),
            'tiket' => (int) $user->pembelians()->where('status', 'lunas')->sum('jumlah_tiket'),
        ];

        return view('pembeli.dashboard', compact('user', 'pembelianTerbaru', 'pengumuman', 'konserTersedia', 'ringkasan'));
    }
}
