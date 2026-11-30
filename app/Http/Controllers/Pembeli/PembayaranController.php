<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pembelian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    /**
     * Use case: Melakukan konfirmasi pembayaran.
     * Pembeli mengunggah bukti transfer -> status menunggu verifikasi admin.
     */
    public function store(Request $request, Pembelian $pembelian)
    {
        Gate::authorize('view', $pembelian);

        if (! $pembelian->bisaBayar()) {
            return back()->with('error', 'Pembelian ini tidak sedang menunggu pembayaran.');
        }

        $data = $request->validate([
            'nama_pengirim' => ['required', 'string', 'max:100'],
            'bank_pengirim' => ['required', 'string', 'max:50'],
            'jumlah_bayar' => ['required', 'integer', 'min:1'],
            'tanggal_transfer' => ['required', 'date', 'before_or_equal:today'],
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Bukti transfer disimpan di disk privat
        $data['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'local');

        DB::transaction(function () use ($pembelian, $data) {
            $pembelian->pembayarans()->create($data + ['status' => 'menunggu']);
            $pembelian->update(['status' => 'verifikasi_pembayaran']);
        });

        return back()->with('success', 'Bukti pembayaran terkirim. Admin akan memverifikasinya.');
    }

    /** Tampilkan gambar bukti transfer milik pembeli sendiri. */
    public function bukti(Pembayaran $pembayaran)
    {
        Gate::authorize('view', $pembayaran->pembelian);
        abort_unless(Storage::disk('local')->exists($pembayaran->bukti_pembayaran), 404);

        return Storage::disk('local')->response($pembayaran->bukti_pembayaran);
    }
}
