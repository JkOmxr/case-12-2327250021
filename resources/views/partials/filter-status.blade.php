{{-- Tab filter status + kotak pencarian. Variabel: $route, $daftar (kunci => label), $status, $cari --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <ul class="nav filter-tab gap-1 flex-wrap">
        @foreach ($daftar as $kunci => $label)
            <li class="nav-item">
                <a class="nav-link {{ $status === $kunci ? 'active' : '' }}" href="{{ route($route, array_filter(['status' => $kunci, 'cari' => $cari])) }}">{{ $label }}</a>
            </li>
        @endforeach
    </ul>
    <form method="GET" action="{{ route($route) }}" class="d-flex gap-2" role="search">
        <input type="hidden" name="status" value="{{ $status }}">
        <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm" placeholder="{{ $placeholder ?? 'Cari nama' }}" aria-label="Cari">
        <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-search"></i><span class="visually-hidden">Cari</span></button>
    </form>
</div>
