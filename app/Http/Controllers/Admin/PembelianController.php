<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembelian;
use Illuminate\Http\Request;

/** Use case: Memverifikasi pembelian tiket (menerima/menolak). */
class PembelianController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'menunggu_verifikasi');
        $cari = $request->query('cari');

        $pembelian = Pembelian::with(['user', 'konser'])
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->when($cari, fn ($q) => $q->where(fn ($q) => $q
                ->where('kode_pembelian', 'like', "%{$cari}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%"))))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pembelian.index', compact('pembelian', 'status', 'cari'));
    }

    public function show(Pembelian $pembelian)
    {
        $pembelian->load(['user', 'konser', 'pembayarans']);
        $pembelian->konser->loadSum(['pembelians as tiket_terpakai' => fn ($q) => $q->where('status', '!=', 'ditolak')], 'jumlah_tiket');

        // Riwayat pembelian lain oleh pembeli yang sama untuk konser yang sama
        $pembelianLain = Pembelian::where('user_id', $pembelian->user_id)
            ->where('konser_id', $pembelian->konser_id)
            ->whereKeyNot($pembelian->id)
            ->where('status', '!=', 'ditolak')
            ->sum('jumlah_tiket');

        return view('admin.pembelian.show', compact('pembelian', 'pembelianLain'));
    }

    public function verifikasi(Request $request, Pembelian $pembelian)
    {
        $data = $request->validate([
            'aksi' => ['required', 'in:terima,tolak'],
            'catatan' => ['nullable', 'required_if:aksi,tolak', 'string', 'max:500'],
        ], [
            'catatan.required_if' => 'Tuliskan alasan penolakan pembelian.',
        ]);

        if ($pembelian->status !== 'menunggu_verifikasi') {
            return back()->with('error', 'Pembelian ini sudah diverifikasi sebelumnya.');
        }

        $diterima = $data['aksi'] === 'terima';

        // Jika ditolak, kuota otomatis kembali karena sisa kuota hanya menghitung pembelian yang tidak ditolak.
        $pembelian->update([
            'status' => $diterima ? 'menunggu_pembayaran' : 'ditolak',
            'catatan_admin' => $data['catatan'] ?? null,
            'diverifikasi_pada' => now(),
        ]);

        return redirect()->route('admin.pembelian.index')->with('success', $diterima
            ? "Pembelian {$pembelian->kode_pembelian} diterima. Pembeli bisa melakukan pembayaran."
            : "Pembelian {$pembelian->kode_pembelian} ditolak.");
    }
}
