<!doctype html>
<html lang="id">
<head>
    {{-- Halaman error sengaja tidak memanggil database/auth agar tetap tampil saat aplikasi bermasalah --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('vendor/fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>@yield('judul') | TiketMusi</title>
</head>
<body>
    <main class="error-wrap">
        <div>
            <div class="error-kode">@yield('kode')</div>
            <h1 class="h2 mt-2">@yield('judul')</h1>
            <p>@yield('pesan')</p>
            <div class="d-flex flex-wrap gap-2 justify-content-center">
                @yield('aksi')
                <a href="{{ url('/') }}" class="btn btn-emas">Ke beranda</a>
            </div>
        </div>
    </main>
    <script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script>
        Swal.fire({ toast: true, position: 'top-end', icon: '@yield('ikon', 'error')', title: @json(trim($__env->yieldContent('judul'))), showConfirmButton: false, timer: 5000 });
    </script>
</body>
</html>
