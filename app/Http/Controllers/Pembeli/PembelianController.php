<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Konser;
use App\Models\Pembayaran;
use App\Models\Pembelian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class PembelianController extends Controller
{
    /** Use case: Melihat status pembelian tiket (daftar). */
    public function index(Request $request)
    {
        $status = $request->query('status');

        $pembelian = $request->user()->pembelians()
            ->with('konser')
            ->when($status && array_key_exists($status, Pembelian::STATUS), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('pembeli.pembelian.index', compact('pembelian', 'status'));
    }

    /** Form pembelian tiket. */
    public function create(Konser $konser)
    {
        $konser->loadSum(['pembelians as tiket_terpakai' => fn ($q) => $q->where('status', '!=', 'ditolak')], 'jumlah_tiket');

        if (! $konser->bisaDibeli()) {
            return redirect()->route('konser.show', $konser)->with('warning', 'Tiket konser ini sedang tidak dijual atau sudah habis.');
        }

        return view('pembeli.pembelian.create', compact('konser'));
    }

    /** Use case: Melakukan pembelian tiket konser. */
    public function store(Request $request, Konser $konser)
    {
        $data = $request->validate([
            'jumlah_tiket' => ['required', 'integer', 'min:1', 'max:'.Pembelian::MAKS_TIKET],
            'setuju' => ['accepted'],
        ], [
            'setuju.accepted' => 'Centang persetujuan syarat pembelian terlebih dahulu.',
            'jumlah_tiket.max' => 'Maksimal '.Pembelian::MAKS_TIKET.' tiket per transaksi.',
        ]);

        // DB::transaction + lockForUpdate: baris konser dikunci selama transaksi
        // sehingga dua pembeli yang membeli bersamaan tidak bisa melebihi kuota (race condition).
        $pembelian = DB::transaction(function () use ($konser, $data, $request) {
            $konser = Konser::whereKey($konser->id)->lockForUpdate()->firstOrFail();

            if (! $konser->bisaDibeli()) {
                throw ValidationException::withMessages(['jumlah_tiket' => 'Penjualan tiket konser ini sudah ditutup atau tiket habis.']);
            }

            if ($data['jumlah_tiket'] > $konser->sisaKuota()) {
                throw ValidationException::withMessages(['jumlah_tiket' => 'Sisa tiket hanya '.$konser->sisaKuota().'.']);
            }

            return Pembelian::create([
                'kode_pembelian' => Pembelian::buatKode(),
                'user_id' => $request->user()->id,
                'konser_id' => $konser->id,
                'jumlah_tiket' => $data['jumlah_tiket'],
                'harga_satuan' => $konser->harga,
                'total_harga' => $konser->harga * $data['jumlah_tiket'],
                'status' => 'menunggu_verifikasi',
            ]);
        });

        return redirect()->route('pembeli.pembelian.show', $pembelian)
            ->with('success', 'Pembelian '.$pembelian->kode_pembelian.' dibuat. Tunggu verifikasi admin sebelum membayar.');
    }

    /** Detail pembelian + form konfirmasi pembayaran. */
    public function show(Pembelian $pembelian)
    {
        Gate::authorize('view', $pembelian); // hanya pemilik pembelian

        $pembelian->load(['konser', 'pembayarans']);
        $rekening = Pembayaran::REKENING_TUJUAN;

        return view('pembeli.pembelian.show', compact('pembelian', 'rekening'));
    }

    /** E-tiket (hanya untuk pembelian yang sudah lunas). */
    public function tiket(Pembelian $pembelian)
    {
        Gate::authorize('view', $pembelian);

        if (! $pembelian->sudahLunas()) {
            return redirect()->route('pembeli.pembelian.show', $pembelian)
                ->with('warning', 'E-tiket terbit setelah pembayaran diverifikasi admin.');
        }

        $pembelian->load(['konser', 'user']);

        return view('pembeli.pembelian.tiket', compact('pembelian'));
    }
}
