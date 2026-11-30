<?php

namespace App\Http\Controllers;

use App\Models\Konser;

class BerandaController extends Controller
{
    /** Halaman utama: konser terdekat (hero) + daftar konser yang akan datang. */
    public function index()
    {
        $konsers = Konser::denganTiketTerpakai()
            ->where('waktu_mulai', '>', now())
            ->orderBy('waktu_mulai')
            ->get();

        $sorotan = $konsers->first(fn (Konser $k) => $k->bisaDibeli()) ?? $konsers->first();

        return view('beranda.index', compact('konsers', 'sorotan'));
    }

    /** Detail konser: poster, video, deskripsi, harga, sisa tiket. */
    public function show(Konser $konser)
    {
        $konser->loadSum(
            ['pembelians as tiket_terpakai' => fn ($q) => $q->where('status', '!=', 'ditolak')],
            'jumlah_tiket'
        );

        return view('beranda.show', compact('konser'));
    }
}
