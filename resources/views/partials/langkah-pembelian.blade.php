{{-- Progres pembelian. $pembelian wajib dikirim. --}}
@php
    $tahap = ['menunggu_verifikasi' => 2, 'ditolak' => 2, 'menunggu_pembayaran' => 3, 'verifikasi_pembayaran' => 4, 'lunas' => 6][$pembelian->status];
    $nama = ['Pembelian dibuat', 'Diverifikasi admin', 'Bukti bayar diunggah', 'Pembayaran diverifikasi', 'E-tiket terbit'];
@endphp
<ol class="langkah">
    @foreach ($nama as $i => $teks)
        @php $no = $i + 1; @endphp
        <li class="{{ $no < $tahap ? 'selesai' : ($no === $tahap ? ($pembelian->status === 'ditolak' ? 'gagal' : 'aktif') : '') }}">{{ $teks }}</li>
    @endforeach
</ol>
