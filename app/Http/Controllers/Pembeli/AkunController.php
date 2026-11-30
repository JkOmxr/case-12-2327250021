<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AkunController extends Controller
{
    /** Use case: Melihat status pendaftaran akun. */
    public function status(Request $request)
    {
        return view('pembeli.akun.status', ['user' => $request->user()]);
    }

    /** Jika pendaftaran ditolak, pembeli dapat memperbaiki data dan mengajukan ulang. */
    public function ajukanUlang(Request $request)
    {
        $user = $request->user();

        if ($user->status_akun !== 'ditolak') {
            return back()->with('error', 'Pengajuan ulang hanya bisa dilakukan jika pendaftaran ditolak.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'regex:/^08[0-9]{8,12}$/'],
            'foto_identitas' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'no_hp.regex' => 'Nomor HP harus diawali 08 dan berisi 10-14 angka.',
        ]);

        if ($user->foto_identitas) {
            Storage::disk('local')->delete($user->foto_identitas);
        }

        $user->update([
            'name' => $data['name'],
            'no_hp' => $data['no_hp'],
            'foto_identitas' => $request->file('foto_identitas')->store('identitas', 'local'),
            'status_akun' => 'menunggu',
            'catatan_verifikasi' => null,
            'diverifikasi_pada' => null,
        ]);

        return back()->with('success', 'Data terkirim. Pendaftaran kamu kembali menunggu verifikasi admin.');
    }

    /** Menampilkan foto identitas milik pembeli yang sedang login (file privat). */
    public function identitas(Request $request)
    {
        $path = $request->user()->foto_identitas;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }
}
