<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;

/** Use case: Melihat pengumuman. */
class PengumumanController extends Controller
{
    public function index()
    {
        $pengumuman = Pengumuman::latest()->paginate(6);

        return view('pembeli.pengumuman.index', compact('pengumuman'));
    }

    public function show(Pengumuman $pengumuman)
    {
        $lainnya = Pengumuman::whereKeyNot($pengumuman->id)->latest()->take(3)->get();

        return view('pembeli.pengumuman.show', compact('pengumuman', 'lainnya'));
    }
}
