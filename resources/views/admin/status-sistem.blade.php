@extends('layouts.admin')
@section('title', 'Status sistem')

@section('content')
<h1 class="mb-1">Status sistem</h1>
<p class="text-abu mb-4">Pemeriksaan otomatis kondisi aplikasi. Muat ulang halaman untuk memeriksa lagi.</p>

@php
    $ikon = ['ok' => ['check-circle-fill', 'success'], 'peringatan' => ['exclamation-triangle-fill', 'warning'], 'gagal' => ['x-octagon-fill', 'danger']];
@endphp

<div class="row g-4">
    <div class="col-xl-8">
        <div class="panel p-0 overflow-hidden mb-4">
            <table class="table tabel-tm">
                <thead><tr><th class="ps-4">Pemeriksaan</th><th>Hasil</th><th class="pe-4">Keterangan</th></tr></thead>
                <tbody>
                    @foreach ($pemeriksaan as $cek)
                        @php [$i, $w] = $ikon[$cek['status']]; @endphp
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $cek['nama'] }}</td>
                            <td><span class="text-{{ $w }} text-nowrap"><i class="bi bi-{{ $i }}"></i> {{ ucfirst($cek['status']) }}</span></td>
                            <td class="pe-4 small">{{ $cek['detail'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="panel">
            <h2 class="panel-judul">Error terbaru <span class="small text-abu fw-normal">(storage/logs/alert-*.log)</span></h2>
            @forelse ($errorTerbaru as $e)
                <div class="py-2 border-top small">
                    <span class="badge text-bg-{{ in_array($e['level'], ['ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY']) ? 'danger' : 'warning' }}">{{ $e['level'] }}</span>
                    <span class="text-abu">{{ $e['waktu']->translatedFormat('d M Y, H:i:s') }}</span>
                    <div class="mt-1 font-monospace text-break">{{ $e['pesan'] }}</div>
                </div>
            @empty
                <x-kosong ikon="emoji-smile" judul="Belum ada error tercatat">Setiap error aplikasi akan dicatat dan tampil di sini.</x-kosong>
            @endforelse
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel">
            <h2 class="panel-judul">Informasi server</h2>
            <dl class="dl-rapi">
                @foreach ($info as $k => $v)<dt>{{ $k }}</dt><dd>{{ $v }}</dd>@endforeach
            </dl>
            <a href="{{ url('/up') }}" target="_blank" class="btn btn-sm btn-outline-secondary mt-3">Cek endpoint /up</a>
        </div>
    </div>
</div>
@endsection
