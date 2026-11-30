@extends('layouts.app')
@section('title', 'Beli tiket '.$konser->nama_konser)

@section('content')
<div class="container" style="max-width: 980px">
    <div class="kepala-halaman">
        <h1>Beli tiket</h1>
        <p>Pembelian akan diverifikasi admin dulu. Setelah diterima, kamu bisa transfer dan mengunggah bukti bayar.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <x-tiket-konser :konser="$konser" class="d-none d-md-grid" />
            <img src="{{ $konser->posterUrl() }}" alt="Poster {{ $konser->nama_konser }}" class="img-fluid rounded-3 border mt-md-3">
        </div>
        <div class="col-md-7">
            <div class="panel">
                <form method="POST" action="{{ route('pembeli.pembelian.store', $konser) }}" novalidate>
                    @csrf
                    <dl class="dl-rapi mb-4">
                        <dt>Konser</dt><dd>{{ $konser->nama_konser }}</dd>
                        <dt>Jadwal</dt><dd>{{ $konser->waktu_mulai->translatedFormat('l, d F Y, H:i') }} WIB</dd>
                        <dt>Harga per tiket</dt><dd>{{ rupiah($konser->harga) }}</dd>
                        <dt>Sisa tiket</dt><dd>{{ $konser->sisaKuota() }}</dd>
                    </dl>

                    <label for="jumlah_tiket" class="form-label">Jumlah tiket</label>
                    @php $maks = min(\App\Models\Pembelian::MAKS_TIKET, $konser->sisaKuota()); @endphp
                    <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1" max="{{ $maks }}" value="{{ old('jumlah_tiket', 1) }}"
                           data-harga="{{ $konser->harga }}" class="form-control form-control-lg @error('jumlah_tiket') is-invalid @enderror" style="max-width: 160px" required>
                    @error('jumlah_tiket')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text">Maksimal {{ $maks }} tiket per transaksi.</div>@enderror

                    <div class="d-flex justify-content-between align-items-center border-top border-bottom py-3 my-4">
                        <span class="fw-semibold">Total bayar</span>
                        <span class="angka-besar" id="total-harga">{{ rupiah($konser->harga) }}</span>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input @error('setuju') is-invalid @enderror" type="checkbox" value="1" id="setuju" name="setuju" @checked(old('setuju'))>
                        <label class="form-check-label" for="setuju">
                            Saya setuju tiket tidak dapat dibatalkan setelah pembayaran diterima, dan nama pada kartu identitas harus sama dengan nama akun saat penukaran tiket.
                        </label>
                        @error('setuju')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">Buat pembelian</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
