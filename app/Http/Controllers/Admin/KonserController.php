<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/** Fitur tambahan: admin mengelola data konser yang tiketnya dijual. */
class KonserController extends Controller
{
    public function index()
    {
        $konser = Konser::denganTiketTerpakai()->orderBy('waktu_mulai')->paginate(10);

        return view('admin.konser.index', compact('konser'));
    }

    public function create()
    {
        return view('admin.konser.form', ['konser' => new Konser(['status_penjualan' => 'dibuka', 'kota' => 'Palembang'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, true);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('konser', 'public');
        }

        Konser::create($data);

        return redirect()->route('admin.konser.index')->with('success', 'Konser ditambahkan.');
    }

    public function edit(Konser $konser)
    {
        return view('admin.konser.form', compact('konser'));
    }

    public function update(Request $request, Konser $konser)
    {
        $data = $this->validasi($request, false);

        // Kuota tidak boleh lebih kecil dari tiket yang sudah dipesan
        if ($data['kuota'] < $konser->tiketTerpakai()) {
            throw ValidationException::withMessages([
                'kuota' => 'Kuota minimal '.$konser->tiketTerpakai().' karena tiket sebanyak itu sudah dipesan.',
            ]);
        }

        if ($request->hasFile('poster')) {
            if ($konser->poster) {
                Storage::disk('public')->delete($konser->poster);
            }
            $data['poster'] = $request->file('poster')->store('konser', 'public');
        }

        $konser->update($data);

        return redirect()->route('admin.konser.index')->with('success', 'Data konser diperbarui.');
    }

    public function destroy(Konser $konser)
    {
        // Relasi pembelians memakai restrictOnDelete, jadi cek dulu agar tampil alert yang jelas
        if ($konser->pembelians()->exists()) {
            return back()->with('error', 'Konser tidak bisa dihapus karena sudah memiliki transaksi. Tutup penjualannya saja.');
        }

        if ($konser->poster) {
            Storage::disk('public')->delete($konser->poster);
        }
        $konser->delete();

        return redirect()->route('admin.konser.index')->with('success', 'Konser dihapus.');
    }

    private function validasi(Request $request, bool $baru): array
    {
        return $request->validate([
            'nama_konser' => ['required', 'string', 'max:150'],
            'artis' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:3000'],
            'lokasi' => ['required', 'string', 'max:150'],
            'kota' => ['required', 'string', 'max:100'],
            'waktu_mulai' => array_merge(['required', 'date'], $baru ? ['after:now'] : []),
            'harga' => ['required', 'integer', 'min:0', 'max:100000000'],
            'kuota' => ['required', 'integer', 'min:1', 'max:1000000'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'video_url' => ['nullable', 'url', 'regex:~(youtube\.com|youtu\.be)~'],
            'status_penjualan' => ['required', 'in:dibuka,ditutup'],
        ], [
            'video_url.regex' => 'Link video harus dari YouTube.',
        ]);
    }
}
