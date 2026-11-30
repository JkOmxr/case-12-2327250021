@props(['ikon' => 'inbox', 'judul' => 'Belum ada data'])
<div class="kosong">
    <i class="bi bi-{{ $ikon }}"></i>
    <p class="fw-semibold text-body mt-2 mb-1">{{ $judul }}</p>
    <div class="small">{{ $slot }}</div>
</div>
