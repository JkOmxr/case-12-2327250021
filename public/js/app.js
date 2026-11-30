/* =========================================================
   TiketMusi — skrip umum (memakai SweetAlert2)
   ========================================================= */
window.TM = {
    // Notifikasi kecil di pojok kanan atas
    toast(icon, pesan) {
        Swal.fire({ toast: true, position: 'top-end', icon, title: pesan, showConfirmButton: false, timer: 4000, timerProgressBar: true });
    },
    // Alert di tengah layar; pesan bisa string atau array (daftar error validasi)
    alert(icon, judul, pesan) {
        const html = Array.isArray(pesan)
            ? '<ul class="text-start mb-0">' + pesan.map(p => '<li>' + TM.escape(p) + '</li>').join('') + '</ul>'
            : TM.escape(pesan);
        Swal.fire({ icon, title: judul, html, confirmButtonText: 'Mengerti', confirmButtonColor: '#9e1f3f' });
    },
    escape(teks) {
        const div = document.createElement('div');
        div.textContent = teks;
        return div.innerHTML;
    },
};

document.addEventListener('DOMContentLoaded', () => {
    // 1) Konfirmasi sebelum submit form yang punya atribut data-konfirmasi
    //    Untuk form verifikasi: tombol "tolak" wajib disertai catatan.
    document.querySelectorAll('form[data-konfirmasi]').forEach(form => {
        form.addEventListener('submit', e => {
            if (form.dataset.sudahDikonfirmasi) return;
            e.preventDefault();
            const tombol = e.submitter;
            const aksi = tombol?.value;
            const catatan = form.querySelector('[name="catatan"]');

            if (aksi === 'tolak' && catatan && !catatan.value.trim()) {
                TM.alert('warning', 'Catatan wajib diisi', 'Tuliskan alasan penolakan sebelum menolak.');
                catatan.focus();
                return;
            }

            const pesan = tombol?.dataset.konfirmasi || form.dataset.konfirmasi;
            Swal.fire({
                icon: aksi === 'tolak' || form.dataset.bahaya ? 'warning' : 'question',
                title: pesan,
                showCancelButton: true,
                confirmButtonText: tombol?.dataset.label || 'Ya, lanjutkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: aksi === 'tolak' || form.dataset.bahaya ? '#9e1f3f' : '#1f8a5a',
                reverseButtons: true,
            }).then(hasil => {
                if (!hasil.isConfirmed) return;
                form.dataset.sudahDikonfirmasi = '1';
                if (tombol && tombol.name) {
                    const input = document.createElement('input');
                    input.type = 'hidden'; input.name = tombol.name; input.value = tombol.value;
                    form.appendChild(input);
                }
                form.requestSubmit ? form.requestSubmit() : form.submit();
            });
        });
    });

    // 2) Cegah klik ganda: tombol submit dinonaktifkan setelah form dikirim
    document.querySelectorAll('form:not([data-konfirmasi])').forEach(form => {
        form.addEventListener('submit', () => {
            form.querySelectorAll('button[type="submit"]').forEach(btn => {
                btn.disabled = true;
                btn.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm me-2"></span>');
            });
        });
    });

    // 3) Pratinjau gambar sebelum upload + tolak file > 2 MB di sisi browser
    document.querySelectorAll('input[type="file"][data-pratinjau]').forEach(input => {
        input.addEventListener('change', () => {
            const file = input.files[0];
            const target = document.querySelector(input.dataset.pratinjau);
            if (!file) return;
            if (file.size > 2 * 1024 * 1024) {
                TM.alert('error', 'File terlalu besar', 'Ukuran maksimal 2 MB. File kamu ' + (file.size / 1048576).toFixed(1) + ' MB.');
                input.value = '';
                return;
            }
            if (target) {
                target.src = URL.createObjectURL(file);
                target.classList.remove('d-none');
            }
        });
    });

    // 4) Hitung total harga otomatis di form pembelian
    const jumlah = document.querySelector('[data-harga]');
    if (jumlah) {
        const total = document.querySelector('#total-harga');
        const hitung = () => {
            const n = parseInt(jumlah.value || 0, 10);
            total.textContent = 'Rp ' + (n * parseInt(jumlah.dataset.harga, 10)).toLocaleString('id-ID');
        };
        jumlah.addEventListener('input', hitung);
        hitung();
    }

    // 5) Sidebar admin di layar kecil
    document.querySelectorAll('[data-buka-sidebar]').forEach(btn => btn.addEventListener('click', () => {
        document.querySelector('.admin-sidebar')?.classList.toggle('terbuka');
    }));
});

// 6) Alert saat koneksi internet terputus / tersambung kembali
window.addEventListener('offline', () => TM.alert('warning', 'Koneksi terputus', 'Periksa koneksi internet kamu. Data yang dikirim saat offline tidak akan tersimpan.'));
window.addEventListener('online', () => TM.toast('success', 'Koneksi tersambung kembali'));
