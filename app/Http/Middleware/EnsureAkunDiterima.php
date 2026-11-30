<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pembeli hanya boleh membeli tiket jika pendaftaran akunnya sudah diterima admin.
 */
class EnsureAkunDiterima
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->akunDiterima()) {
            return redirect()->route('pembeli.akun.status')
                ->with('warning', 'Akun kamu belum diverifikasi admin. Pembelian tiket bisa dilakukan setelah akun diterima.');
        }

        return $next($request);
    }
}
