<!doctype html>
<html lang="id">
<head>
    @include('partials.head')
    <title>@yield('title', 'Dashboard') | Admin TiketMusi</title>
    @stack('styles')
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar" aria-label="Menu admin">
        <a href="{{ route('admin.dashboard') }}" class="brand"><i class="bi bi-ticket-perforated-fill"></i> TiketMusi</a>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>

            <div class="grup">Verifikasi</div>
            <a class="nav-link {{ request()->routeIs('admin.akun.*') ? 'active' : '' }}" href="{{ route('admin.akun.index') }}">
                <i class="bi bi-person-check"></i> Pendaftaran akun
                @if ($antrean['akun']) <span class="badge rounded-pill">{{ $antrean['akun'] }}</span> @endif
            </a>
            <a class="nav-link {{ request()->routeIs('admin.pembelian.*') ? 'active' : '' }}" href="{{ route('admin.pembelian.index') }}">
                <i class="bi bi-cart-check"></i> Pembelian tiket
                @if ($antrean['pembelian']) <span class="badge rounded-pill">{{ $antrean['pembelian'] }}</span> @endif
            </a>
            <a class="nav-link {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}" href="{{ route('admin.pembayaran.index') }}">
                <i class="bi bi-receipt"></i> Pembayaran
                @if ($antrean['pembayaran']) <span class="badge rounded-pill">{{ $antrean['pembayaran'] }}</span> @endif
            </a>

            <div class="grup">Kelola</div>
            <a class="nav-link {{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}" href="{{ route('admin.pengumuman.index') }}"><i class="bi bi-megaphone"></i> Pengumuman</a>
            <a class="nav-link {{ request()->routeIs('admin.konser.*') ? 'active' : '' }}" href="{{ route('admin.konser.index') }}"><i class="bi bi-music-note-beamed"></i> Konser</a>

            <div class="grup">Sistem</div>
            <a class="nav-link {{ request()->routeIs('admin.status-sistem') ? 'active' : '' }}" href="{{ route('admin.status-sistem') }}">
                <i class="bi bi-activity"></i> Status sistem
                @if (count($masalahSistem)) <span class="badge rounded-pill bg-danger text-white">!</span> @endif
            </a>
            <a class="nav-link" href="{{ route('beranda') }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Lihat situs</a>
        </nav>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="btn btn-light d-lg-none" type="button" data-buka-sidebar aria-label="Buka menu"><i class="bi bi-list"></i></button>
            <div class="fw-semibold text-abu d-none d-sm-block">@yield('title', 'Dashboard')</div>
            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="small"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary">Keluar</button>
                </form>
            </div>
        </header>

        <div class="admin-konten">
            {{-- Notifikasi otomatis jika aplikasi bermasalah --}}
            @if (count($masalahSistem))
                <div class="alert alert-danger d-flex gap-3 align-items-start" role="alert">
                    <i class="bi bi-exclamation-octagon-fill fs-4"></i>
                    <div>
                        <div class="fw-bold">Aplikasi perlu diperiksa</div>
                        <ul class="mb-1 ps-3 small">@foreach ($masalahSistem as $m)<li>{{ $m }}</li>@endforeach</ul>
                        <a href="{{ route('admin.status-sistem') }}" class="alert-link small">Buka status sistem</a>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

@include('partials.scripts')
@stack('scripts')
</body>
</html>
