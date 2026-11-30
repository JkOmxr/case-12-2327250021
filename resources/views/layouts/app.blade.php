<!doctype html>
<html lang="id">
<head>
    @include('partials.head')
    <title>@yield('title', 'Tiket konser di Palembang') | TiketMusi</title>
    @stack('styles')
</head>
<body>
    @php $user = auth()->user(); @endphp
    <nav class="navbar navbar-expand-lg navbar-dark navbar-tm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('beranda') }}"><i class="bi bi-ticket-perforated-fill"></i> TiketMusi</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto ms-lg-4">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('beranda', 'konser.show') ? 'active' : '' }}" href="{{ route('beranda') }}#konser">Konser</a></li>
                    @if ($user?->isPembeli())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('pembeli.dashboard') ? 'active' : '' }}" href="{{ route('pembeli.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('pembeli.pembelian.*') ? 'active' : '' }}" href="{{ route('pembeli.pembelian.index') }}">Tiket saya</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('pembeli.pengumuman.*') ? 'active' : '' }}" href="{{ route('pembeli.pengumuman.index') }}">Pengumuman</a></li>
                    @endif
                </ul>
                <ul class="navbar-nav align-items-lg-center gap-lg-2">
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                        <li class="nav-item"><a class="btn btn-emas btn-sm px-3" href="{{ route('register') }}">Daftar akun</a></li>
                    @else
                        @if ($user->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Panel admin</a></li>
                        @endif
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle"></i> {{ $user->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if ($user->isPembeli())
                                    <li><a class="dropdown-item" href="{{ route('pembeli.akun.status') }}">Status akun
                                        <x-status :warna="$user->statusAkunWarna()" :label="$user->statusAkunLabel()" class="ms-1" /></a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">@csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer-tm">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
            <div><strong>TiketMusi</strong><br>Penjualan tiket konser di Palembang</div>
            <div class="text-md-end">Asesmen Pengembang Web LSP UMDP Batch 8<br>Case 12: Penjualan Tiket Konser</div>
        </div>
    </footer>

    @include('partials.scripts')
    @stack('scripts')
</body>
</html>
