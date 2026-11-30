<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konser;
use App\Models\Pembayaran;
use App\Models\Pembelian;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $statistik = [
            'akun_menunggu' => User::where('role', 'pembeli')->where('status_akun', 'menunggu')->count(),
            'pembelian_menunggu' => Pembelian::where('status', 'menunggu_verifikasi')->count(),
            'pembayaran_menunggu' => Pembayaran::where('status', 'menunggu')->count(),
            'pendapatan' => (int) Pembelian::where('status', 'lunas')->sum('total_harga'),
            'tiket_terjual' => (int) Pembelian::where('status', 'lunas')->sum('jumlah_tiket'),
            'total_pembeli' => User::where('role', 'pembeli')->where('status_akun', 'diterima')->count(),
        ];

        // Data grafik: tiket lunas vs tiket dalam proses per konser
        $konsers = Konser::orderBy('waktu_mulai')
            ->withSum(['pembelians as tiket_lunas' => fn ($q) => $q->where('status', 'lunas')], 'jumlah_tiket')
            ->withSum(['pembelians as tiket_proses' => fn ($q) => $q->whereIn('status', ['menunggu_verifikasi', 'menunggu_pembayaran', 'verifikasi_pembayaran'])], 'jumlah_tiket')
            ->get();

        $grafik = [
            'label' => $konsers->pluck('nama_konser'),
            'lunas' => $konsers->map(fn ($k) => (int) $k->tiket_lunas),
            'proses' => $konsers->map(fn ($k) => (int) $k->tiket_proses),
        ];

        $pembelianTerbaru = Pembelian::with(['user', 'konser'])->latest()->take(6)->get();

        return view('admin.dashboard', compact('statistik', 'grafik', 'pembelianTerbaru'));
    }
}
