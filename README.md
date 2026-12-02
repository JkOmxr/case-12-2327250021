# TiketMusi: Case 12 Penjualan Tiket Konser

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

![Beranda TiketMusi](docs/screenshots/beranda.jpg)

## Identitas Asesi

| | |
|---|---|
| Nama | Kevin Kristian |
| NPM | 2327250021 |
| Case | 12: Penjualan Tiket Konser |

## Deskripsi Aplikasi

**TiketMusi** adalah aplikasi web penjualan tiket konser untuk penyelenggara konser di Palembang. Pembeli mendaftar akun dengan foto kartu identitas, lalu setelah akunnya diverifikasi admin, pembeli dapat membeli tiket, mengunggah bukti transfer, memantau status pembelian, dan mendapatkan e-tiket ber-QR code. Admin memverifikasi pendaftaran akun, pembelian, dan pembayaran, serta mengelola pengumuman dan data konser.

Aktor:

- **Pembeli (Pelanggan)**: orang yang membeli tiket konser.
- **Admin**: petugas penyelenggara yang memverifikasi dan mengelola data.

## Fitur Utama

**Pembeli (Pelanggan)**
- [x] Pendaftaran akun (dengan foto kartu identitas) dan melihat status pendaftaran
- [x] Login
- [x] Melakukan pembelian tiket konser
- [x] Melihat status pembelian tiket (beserta progres 5 tahap)
- [x] Konfirmasi pembayaran (unggah bukti transfer)
- [x] Melihat pengumuman

**Admin**
- [x] Login
- [x] Verifikasi pendaftaran akun (terima/tolak)
- [x] Verifikasi pembelian tiket (terima/tolak)
- [x] Verifikasi pembayaran (terima/tolak)
- [x] Kelola pengumuman (tambah, ubah, hapus)

**Fitur tambahan**
- E-tiket dengan QR code yang bisa dicetak / disimpan sebagai PDF.
- Pembeli yang pendaftarannya ditolak dapat memperbaiki data dan mengajukan ulang.
- Pembeli dapat mengunggah ulang bukti bayar jika pembayaran ditolak (riwayat pembayaran tetap tersimpan).
- Admin dapat mengelola data konser (CRUD) termasuk poster dan video YouTube.
- Dashboard admin dengan statistik dan grafik tiket per konser (Chart.js).
- Halaman **Status Sistem** untuk memantau database, penyimpanan, disk, memori, dan error terbaru.

## Penyesuaian Use Case

Sesuai arahan asesor, use case verifikasi mengikuti pola: **pengguna mengunggah bukti/dokumen → status menunggu verifikasi → admin menerima/menolak**. Penerapannya di case ini:

| Use case di soal | Penerapan di TiketMusi |
|---|---|
| Melakukan pendaftaran akun | Pembeli mengisi nama, email, nomor HP, password, dan **mengunggah foto kartu identitas** (KTP/kartu pelajar). Status awal akun: **Menunggu verifikasi**. |
| Melihat status pendaftaran akun | Setelah mendaftar, pembeli langsung masuk dan diarahkan ke halaman **Status akun**. Akun yang belum diterima tetap bisa login dan melihat pengumuman, tetapi **belum bisa membeli tiket** (dicegah middleware `akun.diterima`). |
| Memverifikasi pendaftaran akun | Admin melihat foto identitas, lalu menerima atau menolak. Menolak **wajib** disertai catatan; pembeli bisa memperbaiki data dan mengajukan ulang. |
| Melakukan pembelian tiket konser | Pembeli memilih konser dan jumlah tiket (maks. 4 per transaksi, tidak boleh melebihi sisa kuota). Status: **Menunggu verifikasi pembelian**. |
| Memverifikasi pembelian tiket | Admin memeriksa pembelian (status akun pembeli, sisa kuota, jumlah tiket lain yang dibeli orang yang sama). Diterima → **Menunggu pembayaran**. Ditolak → kuota otomatis kembali. |
| Melakukan konfirmasi pembayaran | Case ini memang memiliki pembayaran, jadi tetap memakai **konfirmasi pembayaran**: pembeli mentransfer ke rekening penyelenggara lalu mengunggah **bukti transfer**. Status: **Pembayaran sedang diverifikasi**. |
| Memverifikasi pembayaran | Admin mencocokkan bukti transfer dengan total tagihan (selisih nominal ditandai merah). Diterima → **Lunas, e-tiket terbit**. Ditolak → pembeli bisa unggah bukti ulang. |
| Melihat / mengelola pengumuman | Admin menambah, mengubah, menghapus pengumuman (dengan gambar). Pembeli melihatnya di dashboard dan menu Pengumuman. |

Alur status pembelian:

```mermaid
stateDiagram-v2
    [*] --> menunggu_verifikasi: Pembeli membeli tiket
    menunggu_verifikasi --> ditolak: Admin tolak pembelian
    menunggu_verifikasi --> menunggu_pembayaran: Admin terima pembelian
    menunggu_pembayaran --> verifikasi_pembayaran: Pembeli unggah bukti transfer
    verifikasi_pembayaran --> menunggu_pembayaran: Admin tolak pembayaran
    verifikasi_pembayaran --> lunas: Admin terima pembayaran
    lunas --> [*]: E-tiket terbit
    ditolak --> [*]
```

## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.2 atau lebih baru (dikembangkan dan diuji dengan PHP 8.3) |
| Laravel | 12.x (terkunci di 12.74.0 pada `composer.lock`) |
| Database | MySQL 5.7+ / MariaDB 10.4+ (diuji di MariaDB 10.11), 5 tabel aplikasi |
| Framework CSS | Bootstrap 5.3.3 |
| Library tambahan | Bootstrap Icons 1.11.3, SweetAlert2 11.26, Chart.js 4.6, QRCode.js 1.0.0, font Bricolage Grotesque & Plus Jakarta Sans |
| Version control | Git + GitHub |

Semua library front-end disimpan lokal di `public/vendor` sehingga aplikasi tetap tampil normal **tanpa koneksi internet** dan tidak perlu `npm install`.

## Pemetaan Ruang Lingkup Soal

| No | Ruang lingkup | Implementasi |
|---|---|---|
| 1 | Laravel sebagai framework PHP | Laravel 12 (`composer.json`) |
| 2 | MySQL, minimal 3 tabel | 5 tabel: `users`, `konsers`, `pembelians`, `pembayarans`, `pengumumans` (`database/migrations`) |
| 3 | Framework CSS | Bootstrap 5.3 + gaya kustom di `public/css/app.css` |
| 4 | Library eksternal | SweetAlert2 (alert), Chart.js (grafik), QRCode.js (e-tiket), Bootstrap Icons |
| 5 | Otentikasi dan otorisasi | `AuthController` (daftar, login, logout, `throttle:5,1`), middleware `role:admin` / `role:pembeli` dan `akun.diterima`, `PembelianPolicy` (pembeli hanya bisa melihat pembeliannya sendiri) |
| 6 | Operasi CRUD | Pengumuman dan Konser (`Admin\PengumumanController`, `Admin\KonserController`), plus create/update untuk pembelian, pembayaran, verifikasi |
| 7 | Alert saat aplikasi bermasalah | SweetAlert untuk sukses/gagal/validasi, halaman error kustom (403, 404, 419, 429, 500, 503), halaman khusus saat **database mati**, log `storage/logs/alert-*.log`, banner peringatan + halaman Status Sistem di admin, alert saat koneksi internet terputus |
| 8 | Unsur multimedia | Poster konser (gambar), video hero di beranda, video YouTube/video lokal di detail konser, gambar pengumuman, foto identitas & bukti transfer, QR code e-tiket |
| 9 | GitHub sebagai VCS | Riwayat commit bertahap di repositori ini |
| 10 | Dokumentasi README | Dokumen ini |

## Struktur Database

| Tabel | Isi | Kolom penting |
|---|---|---|
| `users` | Akun admin dan pembeli | `role` (admin/pembeli), `foto_identitas`, `status_akun` (menunggu/diterima/ditolak), `catatan_verifikasi`, `diverifikasi_pada` |
| `konsers` | Konser yang dijual | `nama_konser`, `artis`, `lokasi`, `kota`, `waktu_mulai`, `harga`, `kuota`, `poster`, `video_url`, `status_penjualan` |
| `pembelians` | Transaksi pembelian tiket | `kode_pembelian`, `user_id`, `konser_id`, `jumlah_tiket`, `harga_satuan`, `total_harga`, `status`, `catatan_admin` |
| `pembayarans` | Konfirmasi pembayaran (bukti transfer) | `pembelian_id`, `nama_pengirim`, `bank_pengirim`, `jumlah_bayar`, `tanggal_transfer`, `bukti_pembayaran`, `status`, `catatan_admin` |
| `pengumumans` | Pengumuman dari admin | `user_id` (admin), `judul`, `isi`, `gambar` |

```mermaid
erDiagram
    users ||--o{ pembelians : "membuat"
    konsers ||--o{ pembelians : "dibeli lewat"
    pembelians ||--o{ pembayarans : "dikonfirmasi dengan"
    users ||--o{ pengumumans : "admin menulis"

    users {
        bigint id PK
        string name
        string email UK
        string no_hp
        string password
        enum role
        string foto_identitas
        enum status_akun
        text catatan_verifikasi
        timestamp diverifikasi_pada
    }
    konsers {
        bigint id PK
        string nama_konser
        string artis
        text deskripsi
        string lokasi
        string kota
        datetime waktu_mulai
        int harga
        int kuota
        string poster
        string video_url
        enum status_penjualan
    }
    pembelians {
        bigint id PK
        string kode_pembelian UK
        bigint user_id FK
        bigint konser_id FK
        tinyint jumlah_tiket
        int harga_satuan
        int total_harga
        enum status
        text catatan_admin
        timestamp diverifikasi_pada
    }
    pembayarans {
        bigint id PK
        bigint pembelian_id FK
        string nama_pengirim
        string bank_pengirim
        int jumlah_bayar
        date tanggal_transfer
        string bukti_pembayaran
        enum status
        text catatan_admin
        timestamp diverifikasi_pada
    }
    pengumumans {
        bigint id PK
        bigint user_id FK
        string judul
        text isi
        string gambar
    }
```

Catatan desain:

- **Sisa kuota tidak disimpan**, tetapi dihitung: `kuota - SUM(jumlah_tiket)` dari pembelian yang statusnya bukan `ditolak`. Jadi saat pembelian ditolak, kuota otomatis kembali.
- **Pembelian memakai `DB::transaction` + `lockForUpdate()`** pada baris konser, sehingga dua pembeli yang membeli bersamaan tidak bisa melebihi kuota (mencegah *race condition*).
- `pembelians.konser_id` memakai `restrictOnDelete`: konser yang sudah punya transaksi tidak bisa dihapus (admin mendapat alert dan disarankan menutup penjualan).
- Satu pembelian bisa punya beberapa pembayaran (jika bukti sebelumnya ditolak), sehingga riwayatnya tetap tercatat.
- Foto identitas dan bukti transfer disimpan di **disk privat** (`storage/app/private`) dan hanya bisa dibuka lewat route yang dicek hak aksesnya. Poster dan gambar pengumuman disimpan di disk publik (`storage/app/public`).

## Instalasi

Kebutuhan: PHP 8.2+, Composer 2, MySQL/MariaDB (misalnya dari XAMPP), dan Git. Pastikan ekstensi PHP `pdo_mysql`, `fileinfo`, `mbstring`, dan `openssl` aktif di `php.ini`. **Node.js/NPM tidak diperlukan.**

```bash
git clone https://github.com/<username-github>/case-12-2327250021.git
cd case-12-2327250021
composer install
cp .env.example .env          # Windows CMD: copy .env.example .env
php artisan key:generate
```

Buat database kosong bernama `tiket_konser` (misalnya lewat phpMyAdmin), lalu sesuaikan `.env` bila perlu:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tiket_konser
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan:

```bash
php artisan storage:link      # agar poster & gambar pengumuman tampil
php artisan migrate --seed    # buat tabel + data demo
php artisan serve
```

Buka <http://127.0.0.1:8000>.

Untuk mengembalikan data demo ke kondisi awal: `php artisan migrate:fresh --seed`.

## Akun Demo

Semua password: **`password`**

| Role | Email | Keterangan |
|---|---|---|
| Admin | `admin@tiketmusi.test` | Akses panel admin |
| Pembeli | `pembeli@tiketmusi.test` | Akun diterima, punya pembelian di semua status (lunas, verifikasi pembayaran, menunggu pembayaran) |
| Pembeli | `dimas@tiketmusi.test` | Akun diterima, punya pembelian yang menunggu verifikasi dan yang ditolak |
| Pembeli | `budi@tiketmusi.test` | Akun **menunggu** verifikasi (belum bisa membeli) |
| Pembeli | `sari@tiketmusi.test` | Akun **ditolak**, bisa mencoba fitur ajukan ulang |

Nama, kartu identitas, dan bukti transfer pada data demo adalah **data dummy** (fiktif).

## Dependensi

**Composer (`composer.json`)**

| Package | Fungsi |
|---|---|
| `laravel/framework` ^12.0 | Framework utama: routing, Eloquent ORM, Blade, validasi, otentikasi, storage |
| `laravel/tinker` | Konsol interaktif untuk mencoba query/model |
| `phpunit/phpunit` (dev) | Menjalankan feature test |
| `fakerphp/faker` (dev) | Data palsu untuk factory saat pengujian |
| `laravel/pint` (dev) | Merapikan format kode PHP |
| `mockery/mockery`, `nunomaduro/collision`, `laravel/pail`, `laravel/sail` (dev) | Bawaan Laravel untuk pengujian dan debugging |

**Library front-end (disimpan lokal di `public/vendor`)**

| Library | Versi | Fungsi |
|---|---|---|
| Bootstrap | 5.3.3 | Framework CSS: grid, form, tabel, navbar, dropdown |
| Bootstrap Icons | 1.11.3 | Ikon |
| SweetAlert2 | 11.26.26 | Alert & konfirmasi (sukses, error, validasi, hapus, verifikasi) |
| Chart.js | 4.6.2 | Grafik tiket per konser di dashboard admin |
| QRCode.js | 1.0.0 | QR code pada e-tiket |
| Bricolage Grotesque, Plus Jakarta Sans (@fontsource) | 5.3.0 | Font judul dan teks (lisensi OFL) |

## Pengujian

Aplikasi dilengkapi 18 test (137 assertion): 16 *feature test* yang menguji alur utama (pendaftaran, login, verifikasi akun, pembelian, batas kuota, pembayaran diterima/ditolak, e-tiket, otorisasi, CRUD pengumuman, dan semua halaman dengan data demo) serta 2 *unit test* untuk helper `rupiah()` dan konversi link YouTube.

```bash
php artisan test
```

Test memakai SQLite in-memory sehingga tidak mengubah database MySQL. Test juga sudah dijalankan terhadap MariaDB dengan hasil yang sama.

## Struktur Folder Penting

```
app/
├── Http/Controllers/
│   ├── AuthController.php          # daftar, login, logout
│   ├── BerandaController.php       # beranda & detail konser
│   ├── Pembeli/                    # dashboard, status akun, pembelian, pembayaran, pengumuman
│   └── Admin/                      # dashboard, verifikasi akun/pembelian/pembayaran, CRUD, status sistem
├── Http/Middleware/                # EnsureRole, EnsureAkunDiterima
├── Models/                         # User, Konser, Pembelian, Pembayaran, Pengumuman
├── Policies/PembelianPolicy.php
├── Services/PemantauSistem.php     # pemeriksaan kesehatan aplikasi
└── helpers.php                     # fungsi rupiah()
bootstrap/app.php                   # alias middleware + penanganan error (alert)
database/migrations, seeders/       # struktur tabel + data demo (seeders/assets = gambar dummy)
resources/views/                    # Blade: layouts, beranda, auth, pembeli, admin, errors
public/css/app.css, public/js/app.js
public/vendor/                      # library front-end lokal
tests/Feature/AlurPenjualanTiketTest.php
tests/Unit/HelperTest.php
```

## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| Claude (Anthropic), model Claude Opus 5.5 | Menganalisis soal dan arahan asesor, merancang database dan alur status, membuat migration, model, controller, middleware, policy, view Blade, CSS/JS, seeder beserta gambar & video dummy, penanganan error/alert, halaman status sistem, feature test, README ini, serta menyusun proposal Tugas 2 | [Link percakapan](https://claude.ai/share/e8706db8-c048-4df4-a1f4-130de885bddb) |

Rincian bagian yang dikerjakan dengan bantuan AI dapat dilihat pada link percakapan di tabel di atas.

## Screenshot

**Detail konser (poster + video)**
![Detail konser](docs/screenshots/detail-konser.jpg)

**Konfirmasi pembayaran (pembeli)**
![Konfirmasi pembayaran](docs/screenshots/konfirmasi-pembayaran.jpg)

**E-tiket dengan QR code**
![E-tiket](docs/screenshots/e-tiket.jpg)

**Dashboard admin**
![Dashboard admin](docs/screenshots/admin-dashboard.jpg)

**Verifikasi pendaftaran akun**
![Verifikasi akun](docs/screenshots/admin-verifikasi-akun.jpg)

**Verifikasi pembayaran (selisih nominal ditandai)**
![Verifikasi pembayaran](docs/screenshots/admin-verifikasi-pembayaran.jpg)

**Status sistem (pemantauan & error terbaru)**
![Status sistem](docs/screenshots/admin-status-sistem.jpg)

**Alert saat database tidak dapat diakses**
![Alert database](docs/screenshots/alert-database.jpg)

**Tampilan mobile**

<img src="docs/screenshots/mobile-beranda.jpg" alt="Tampilan mobile" width="320">
