@extends('layouts.app')
@section('title', 'Pembelian '.$pembelian->kode_pembelian)

@section('content')
<div class="container">
    <div class="kepala-halaman d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <a href="{{ route('pembeli.pembelian.index') }}" class="small fw-semibold"><i class="bi bi-arrow-left"></i> Tiket saya</a>
            <h1 class="mt-2">{{ $pembelian->kode_pembelian }}</h1>
            <p>Dibuat {{ $pembelian->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
        </div>
        <x-status :warna="$pembelian->statusWarna()" :label="$pembelian->statusLabel()" class="fs-6" />
    </div>

    <div class="panel mb-4">
        @include('partials.langkah-pembelian')
    </div>

    <div class="row g-4">
        {{-- Rincian pesanan --}}
        <div class="col-lg-5">
            <div class="panel">
                <h2 class="panel-judul">Rincian pesanan</h2>
                <div class="d-flex gap-3 mb-3">
                    <img src="{{ $pembelian->konser->posterUrl() }}" alt="" class="thumb" style="width: 72px; height: 96px">
                    <div>
                        <a href="{{ route('konser.show', $pembelian->konser) }}" class="fw-bold text-body">{{ $pembelian->konser->nama_konser }}</a>
                        <div class="small text-abu">{{ $pembelian->konser->artis }}</div>
                        <div class="small text-abu">{{ $pembelian->konser->waktu_mulai->translatedFormat('d F Y, H:i') }} WIB</div>
                        <div class="small text-abu">{{ $pembelian->konser->lokasi }}</div>
                    </div>
                </div>
                <dl class="dl-rapi">
                    <dt>Jumlah tiket</dt><dd>{{ $pembelian->jumlah_tiket }}</dd>
                    <dt>Harga satuan</dt><dd>{{ rupiah($pembelian->harga_satuan) }}</dd>
                    <dt>Total tagihan</dt><dd class="fs-5">{{ rupiah($pembelian->total_harga) }}</dd>
                </dl>
            </div>
        </div>

        {{-- Aksi sesuai status --}}
        <div class="col-lg-7">
            @switch($pembelian->status)
                @case('menunggu_verifikasi')
                    <div class="panel">
                        <h2 class="panel-judul">Menunggu verifikasi admin</h2>
                        <p class="mb-0">Admin sedang memeriksa pembelian ini. Setelah diterima, rekening tujuan dan form konfirmasi pembayaran akan muncul di sini.</p>
                    </div>
                    @break

                @case('ditolak')
                    <div class="panel border-danger">
                        <h2 class="panel-judul text-danger">Pembelian ditolak</h2>
                        <p>{{ $pembelian->catatan_admin ?: 'Tidak ada catatan dari admin.' }}</p>
                        <p class="small text-abu mb-3">Kuota tiket sudah dikembalikan. Kamu bisa membuat pembelian baru.</p>
                        <a href="{{ route('konser.show', $pembelian->konser) }}" class="btn btn-outline-primary">Beli ulang</a>
                    </div>
                    @break

                @case('menunggu_pembayaran')
                    <div class="panel">
                        <h2 class="panel-judul">Konfirmasi pembayaran</h2>
                        <p>Transfer tepat <strong>{{ rupiah($pembelian->total_harga) }}</strong> ke salah satu rekening berikut, lalu unggah buktinya.</p>
                        <div class="row g-2 mb-4">
                            @foreach ($rekening as $r)
                                <div class="col-sm-6"><div class="rekening">
                                    <div class="small fw-semibold">{{ $r['bank'] }}</div>
                                    <div class="rekening__nomor">{{ $r['nomor'] }}</div>
                                    <div class="small text-abu">a.n. {{ $r['atas_nama'] }}</div>
                                </div></div>
                            @endforeach
                        </div>

                        <form method="POST" action="{{ route('pembeli.pembayaran.store', $pembelian) }}" enctype="multipart/form-data" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="nama_pengirim" class="form-label">Nama pemilik rekening</label>
                                    <input type="text" id="nama_pengirim" name="nama_pengirim" value="{{ old('nama_pengirim', auth()->user()->name) }}" class="form-control @error('nama_pengirim') is-invalid @enderror" required>
                                    @error('nama_pengirim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-sm-6">
                                    <label for="bank_pengirim" class="form-label">Bank / e-wallet pengirim</label>
                                    <input type="text" id="bank_pengirim" name="bank_pengirim" value="{{ old('bank_pengirim') }}" list="daftar-bank" class="form-control @error('bank_pengirim') is-invalid @enderror" required>
                                    <datalist id="daftar-bank"><option value="BCA"><option value="BRI"><option value="BNI"><option value="Mandiri"><option value="BSI"><option value="Sumsel Babel"><option value="DANA"><option value="OVO"><option value="GoPay"></datalist>
                                    @error('bank_pengirim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-sm-6">
                                    <label for="jumlah_bayar" class="form-label">Jumlah transfer (Rp)</label>
                                    <input type="number" id="jumlah_bayar" name="jumlah_bayar" min="1" value="{{ old('jumlah_bayar', $pembelian->total_harga) }}" class="form-control @error('jumlah_bayar') is-invalid @enderror" required>
                                    @error('jumlah_bayar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-sm-6">
                                    <label for="tanggal_transfer" class="form-label">Tanggal transfer</label>
                                    <input type="date" id="tanggal_transfer" name="tanggal_transfer" max="{{ now()->toDateString() }}" value="{{ old('tanggal_transfer', now()->toDateString()) }}" class="form-control @error('tanggal_transfer') is-invalid @enderror" required>
                                    @error('tanggal_transfer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label for="bukti_pembayaran" class="form-label">Foto / screenshot bukti transfer</label>
                                    <input type="file" id="bukti_pembayaran" name="bukti_pembayaran" accept="image/jpeg,image/png,image/webp" data-pratinjau="#pratinjau-bukti" class="form-control @error('bukti_pembayaran') is-invalid @enderror" required>
                                    @error('bukti_pembayaran')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB.</div>@enderror
                                    <img id="pratinjau-bukti" class="d-none mt-2 rounded border" style="max-height: 200px" alt="Pratinjau bukti">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg mt-4 w-100">Kirim bukti pembayaran</button>
                        </form>
                    </div>
                    @break

                @case('verifikasi_pembayaran')
                    <div class="panel">
                        <h2 class="panel-judul">Bukti pembayaran sedang diperiksa</h2>
                        <p class="mb-0">Admin akan mencocokkan bukti transfer dengan rekening. E-tiket terbit setelah pembayaran diterima.</p>
                    </div>
                    @break

                @case('lunas')
                    <div class="panel panel--gelap">
                        <h2 class="panel-judul">E-tiket sudah terbit</h2>
                        <p class="text-white-50">Tunjukkan e-tiket dan kartu identitas asli saat penukaran gelang di lokasi konser.</p>
                        <a href="{{ route('pembeli.pembelian.tiket', $pembelian) }}" class="btn btn-emas btn-lg"><i class="bi bi-ticket-perforated"></i> Buka e-tiket</a>
                    </div>
                    @break
            @endswitch

            {{-- Riwayat pembayaran --}}
            @if ($pembelian->pembayarans->isNotEmpty())
                <div class="panel mt-4">
                    <h2 class="panel-judul">Riwayat konfirmasi pembayaran</h2>
                    @foreach ($pembelian->pembayarans as $bayar)
                        <div class="d-flex justify-content-between gap-3 py-3 border-top">
                            <div>
                                <div class="fw-semibold">{{ rupiah($bayar->jumlah_bayar) }} dari {{ $bayar->bank_pengirim }}</div>
                                <div class="small text-abu">Dikirim {{ $bayar->created_at->translatedFormat('d M Y, H:i') }}, transfer {{ $bayar->tanggal_transfer->translatedFormat('d M Y') }}</div>
                                @if ($bayar->catatan_admin)<div class="small text-danger mt-1">Catatan admin: {{ $bayar->catatan_admin }}</div>@endif
                                <a href="{{ route('pembeli.pembayaran.bukti', $bayar) }}" target="_blank" class="small">Lihat bukti</a>
                            </div>
                            <div><x-status :warna="$bayar->statusWarna()" :label="$bayar->statusLabel()" /></div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
