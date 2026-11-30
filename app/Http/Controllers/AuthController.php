<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function formDaftar()
    {
        return view('auth.daftar');
    }

    /** Use case: Melakukan pendaftaran akun (status awal "menunggu"). */
    public function daftar(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'no_hp' => ['required', 'regex:/^08[0-9]{8,12}$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'foto_identitas' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'no_hp.regex' => 'Nomor HP harus diawali 08 dan berisi 10-14 angka.',
        ]);

        // Foto identitas disimpan di disk privat (tidak bisa diakses lewat URL publik)
        $data['foto_identitas'] = $request->file('foto_identitas')->store('identitas', 'local');
        $data['role'] = 'pembeli';
        $data['status_akun'] = 'menunggu';

        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pembeli.akun.status')
            ->with('success', 'Pendaftaran berhasil. Akun kamu sedang menunggu verifikasi admin.');
    }

    public function formLogin()
    {
        return view('auth.login');
    }

    /** Use case: Login ke aplikasi (admin & pembeli memakai form yang sama). */
    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($kredensial, $request->boolean('ingat'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah.']);
        }

        $request->session()->regenerate(); // cegah session fixation
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang, '.$user->name.'.');
        }

        return redirect()->intended(route('pembeli.dashboard'))->with('success', 'Halo, '.$user->name.'!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('success', 'Kamu sudah keluar.');
    }
}
