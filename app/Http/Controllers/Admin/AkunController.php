<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Use case: Memverifikasi pendaftaran akun (menerima/menolak). */
class AkunController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'menunggu');
        $cari = $request->query('cari');

        $akun = User::where('role', 'pembeli')
            ->when($status !== 'semua', fn ($q) => $q->where('status_akun', $status))
            ->when($cari, fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$cari}%")->orWhere('email', 'like', "%{$cari}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.akun.index', compact('akun', 'status', 'cari'));
    }

    public function show(User $user)
    {
        abort_if($user->isAdmin(), 404);
        $user->loadCount('pembelians');

        return view('admin.akun.show', compact('user'));
    }

    public function identitas(User $user)
    {
        abort_unless($user->foto_identitas && Storage::disk('local')->exists($user->foto_identitas), 404);

        return Storage::disk('local')->response($user->foto_identitas);
    }

    public function verifikasi(Request $request, User $user)
    {
        abort_if($user->isAdmin(), 404);

        $data = $request->validate([
            'aksi' => ['required', 'in:terima,tolak'],
            'catatan' => ['nullable', 'required_if:aksi,tolak', 'string', 'max:500'],
        ], [
            'catatan.required_if' => 'Tuliskan alasan penolakan agar pendaftar tahu apa yang harus diperbaiki.',
        ]);

        if ($user->status_akun !== 'menunggu') {
            return back()->with('error', 'Akun ini sudah diverifikasi sebelumnya.');
        }

        $diterima = $data['aksi'] === 'terima';
        $user->update([
            'status_akun' => $diterima ? 'diterima' : 'ditolak',
            'catatan_verifikasi' => $data['catatan'] ?? null,
            'diverifikasi_pada' => now(),
        ]);

        return redirect()->route('admin.akun.index')
            ->with('success', 'Pendaftaran '.$user->name.($diterima ? ' diterima.' : ' ditolak.'));
    }
}
