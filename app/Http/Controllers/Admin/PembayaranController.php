<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** Use case: Memverifikasi pembayaran (menerima/menolak). */
class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'menunggu');
        $cari = $request->query('cari');

        $pembayaran = Pembayaran::with(['pembelian.user', 'pembelian.konser'])
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->when($cari, fn ($q) => $q->whereHas('pembelian', fn ($p) => $p
                ->where('kode_pembelian', 'like', "%{$cari}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%"))))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pembayaran.index', compact('pembayaran', 'status', 'cari'));
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load(['pembelian.user', 'pembelian.konser', 'pembelian.pembayarans']);

        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function bukti(Pembayaran $pembayaran)
    {
        abort_unless(Storage::disk('local')->exists($pembayaran->bukti_pembayaran), 404);

        return Storage::disk('local')->response($pembayaran->bukti_pembayaran);
    }

    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'aksi' => ['required', 'in:terima,tolak'],
            'catatan' => ['nullable', 'required_if:aksi,tolak', 'string', 'max:500'],
        ], [
            'catatan.required_if' => 'Tuliskan alasan penolakan, misalnya nominal tidak sesuai.',
        ]);

        if ($pembayaran->status !== 'menunggu') {
            return back()->with('error', 'Pembayaran ini sudah diverifikasi sebelumnya.');
        }

        $diterima = $data['aksi'] === 'terima';

        // Status pembayaran dan pembelian diubah bersamaan dalam satu transaksi
        DB::transaction(function () use ($pembayaran, $data, $diterima) {
            $pembayaran->update([
                'status' => $diterima ? 'diterima' : 'ditolak',
                'catatan_admin' => $data['catatan'] ?? null,
                'diverifikasi_pada' => now(),
            ]);

            // Diterima -> lunas (e-tiket terbit). Ditolak -> pembeli bisa unggah bukti ulang.
            $pembayaran->pembelian->update([
                'status' => $diterima ? 'lunas' : 'menunggu_pembayaran',
            ]);
        });

        $kode = $pembayaran->pembelian->kode_pembelian;

        return redirect()->route('admin.pembayaran.index')->with('success', $diterima
            ? "Pembayaran {$kode} diterima. E-tiket sudah terbit untuk pembeli."
            : "Pembayaran {$kode} ditolak. Pembeli diminta mengunggah bukti ulang.");
    }
}
