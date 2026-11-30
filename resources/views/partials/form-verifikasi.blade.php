{{-- Form terima/tolak. Variabel: $action (URL), $objek (teks, mis. "pendaftaran ini") --}}
<form method="POST" action="{{ $action }}" data-konfirmasi="Lanjutkan verifikasi?" novalidate>
    @csrf @method('PATCH')
    <label for="catatan" class="form-label">Catatan untuk pembeli</label>
    <textarea id="catatan" name="catatan" rows="3" class="form-control @error('catatan') is-invalid @enderror" placeholder="Wajib diisi jika menolak. Contoh: foto identitas buram.">{{ old('catatan') }}</textarea>
    @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="d-flex gap-2 mt-3">
        <button type="submit" name="aksi" value="terima" class="btn btn-success flex-fill" data-konfirmasi="Terima {{ $objek }}?" data-label="Ya, terima">
            <i class="bi bi-check-lg"></i> Terima
        </button>
        <button type="submit" name="aksi" value="tolak" class="btn btn-outline-danger flex-fill" data-konfirmasi="Tolak {{ $objek }}?" data-label="Ya, tolak">
            <i class="bi bi-x-lg"></i> Tolak
        </button>
    </div>
</form>
