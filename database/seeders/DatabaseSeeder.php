<?php

namespace Database\Seeders;

use App\Models\Konser;
use App\Models\Pembayaran;
use App\Models\Pembelian;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Data demo untuk presentasi. Semua nama, kartu identitas, dan bukti transfer
 * adalah DATA DUMMY (fiktif).
 *
 * Jalankan: php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Akun ----------
        $admin = User::create([
            'name' => 'Admin TiketMusi',
            'email' => 'admin@tiketmusi.test',
            'no_hp' => '081200000001',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status_akun' => 'diterima',
            'diverifikasi_pada' => now(),
        ]);

        $rina = $this->pembeli('Rina Oktaviani', 'pembeli@tiketmusi.test', 'identitas-1.jpg', 'diterima');
        $budi = $this->pembeli('Budi Santoso', 'budi@tiketmusi.test', 'identitas-2.jpg', 'menunggu');
        $this->pembeli('Sari Wulandari', 'sari@tiketmusi.test', 'identitas-3.jpg', 'ditolak',
            'Foto identitas buram dan nama tidak terbaca. Silakan unggah ulang foto yang jelas.');
        $dimas = $this->pembeli('Dimas Pratama', 'dimas@tiketmusi.test', 'identitas-4.jpg', 'diterima');
        $this->pembeli('Ayu Lestari', 'ayu@tiketmusi.test', 'identitas-5.jpg', 'menunggu');

        // ---------- Konser ----------
        $daftarKonser = [
            ['Senandung Musi Fest 2027', 'Nadira & Orkes Batanghari', 'Jakabaring Sport City', '2027-01-23 19:00', 350000, 500, 'dibuka',
                'Malam festival pop dan melayu di tepi Sungai Musi. Nadira bersama Orkes Batanghari membawakan lagu-lagu hits dan aransemen ulang lagu daerah Sumatera Selatan.'],
            ['Ampera Rock Night', 'The Kemaro', 'Benteng Kuto Besak', '2027-02-13 20:00', 250000, 300, 'dibuka',
                'Konser rock terbuka dengan latar Jembatan Ampera. The Kemaro merayakan sepuluh tahun perjalanan mereka dengan setlist penuh dari tiga album.'],
            ['Jazz di Tepian Musi', 'Raka Pradipta Quartet', 'Dermaga Point', '2027-03-06 19:30', 450000, 150, 'dibuka',
                'Pertunjukan jazz intim dengan kapasitas terbatas. Raka Pradipta Quartet membawakan komposisi baru yang terinspirasi dari irama dulmuluk.'],
            ['Sriwijaya Indie Showcase', 'Lintas Senja', 'Gedung Kesenian Palembang', '2027-03-27 16:00', 150000, 200, 'dibuka',
                'Panggung untuk musisi independen Palembang. Lintas Senja menjadi penampil utama, ditemani tiga band pembuka pilihan kurator.'],
            ['Simfoni Songket', 'Orkestra Muda Sumsel', 'Griya Agung', '2027-04-17 19:00', 200000, 250, 'ditutup',
                'Konser orkestra yang memadukan musik klasik dan motif musik tradisional Sumatera Selatan. Penjualan tiket dibuka setelah pengumuman jadwal resmi.'],
        ];

        $konser = [];
        foreach ($daftarKonser as $i => [$nama, $artis, $lokasi, $waktu, $harga, $kuota, $status, $deskripsi]) {
            $konser[] = Konser::create([
                'nama_konser' => $nama,
                'artis' => $artis,
                'deskripsi' => $deskripsi,
                'lokasi' => $lokasi,
                'kota' => 'Palembang',
                'waktu_mulai' => $waktu,
                'harga' => $harga,
                'kuota' => $kuota,
                'poster' => $this->salinGambar('konser-'.($i + 1).'.jpg', 'konser'),
                'status_penjualan' => $status,
            ]);
        }

        // ---------- Pembelian & pembayaran dengan berbagai status ----------
        // 1) Lunas (pembayaran diterima)
        $lunas = $this->pembelian($rina, $konser[0], 2, 'lunas', now()->subDays(12));
        $this->pembayaran($lunas, 'Rina Oktaviani', 'BCA', 'bukti-1.jpg', 'diterima', now()->subDays(11));

        // 2) Pembayaran sedang diverifikasi (bukti pertama ditolak, lalu upload ulang)
        $verifikasi = $this->pembelian($rina, $konser[2], 1, 'verifikasi_pembayaran', now()->subDays(4));
        $this->pembayaran($verifikasi, 'Rina Oktaviani', 'BRI', 'bukti-4.jpg', 'ditolak', now()->subDays(3),
            'Nominal transfer tidak sesuai total tagihan.');
        $this->pembayaran($verifikasi, 'Rina Oktaviani', 'BRI', 'bukti-2.jpg', 'menunggu', now()->subDays(2));

        // 3) Menunggu pembayaran (pembelian sudah diterima admin)
        $this->pembelian($rina, $konser[3], 2, 'menunggu_pembayaran', now()->subDay());

        // 4) Menunggu verifikasi pembelian
        $this->pembelian($dimas, $konser[1], 3, 'menunggu_verifikasi', now()->subHours(5));

        // 5) Pembayaran milik pembeli lain yang menunggu verifikasi
        $dimasBayar = $this->pembelian($dimas, $konser[0], 1, 'verifikasi_pembayaran', now()->subDays(2));
        $this->pembayaran($dimasBayar, 'Dimas Pratama', 'Mandiri', 'bukti-3.jpg', 'menunggu', now()->subDay());

        // 6) Pembelian yang ditolak
        $this->pembelian($dimas, $konser[2], 5, 'ditolak', now()->subDays(6),
            'Pembelian melebihi batas 4 tiket per akun untuk konser kapasitas terbatas.');

        // ---------- Pengumuman ----------
        $pengumuman = [
            ['Penukaran e-tiket menjadi gelang masuk', 'pengumuman-1.jpg',
                "E-tiket ditukar menjadi gelang masuk di booth penukaran pada hari konser mulai pukul 13.00 WIB.\n\nBawa e-tiket (cetak atau di ponsel) dan kartu identitas asli yang sama dengan data akun. Satu e-tiket hanya bisa ditukar satu kali."],
            ['Jadwal open gate Senandung Musi Fest 2027', 'pengumuman-2.jpg',
                "Pintu masuk Jakabaring Sport City dibuka pukul 17.00 WIB. Penonton diimbau datang lebih awal karena antrean pemeriksaan tas.\n\nDilarang membawa senjata tajam, minuman keras, kamera profesional, dan payung."],
            ['Unggah bukti pembayaran maksimal 1x24 jam', 'pengumuman-3.jpg',
                "Setelah pembelian diterima admin, unggah bukti transfer paling lambat 1x24 jam. Pastikan nominal transfer sama persis dengan total tagihan agar verifikasi tidak ditolak."],
        ];

        foreach ($pengumuman as $i => [$judul, $gambar, $isi]) {
            $p = Pengumuman::create([
                'user_id' => $admin->id,
                'judul' => $judul,
                'isi' => $isi,
                'gambar' => $this->salinGambar($gambar, 'pengumuman'),
            ]);
            $p->forceFill(['created_at' => now()->subDays(3 - $i), 'updated_at' => now()->subDays(3 - $i)])->save();
        }
    }

    private function pembeli(string $nama, string $email, string $identitas, string $status, ?string $catatan = null): User
    {
        return User::create([
            'name' => $nama,
            'email' => $email,
            'no_hp' => '0812'.random_int(10000000, 99999999),
            'password' => Hash::make('password'),
            'role' => 'pembeli',
            'foto_identitas' => $this->salinGambar($identitas, 'identitas', 'local'),
            'status_akun' => $status,
            'catatan_verifikasi' => $catatan,
            'diverifikasi_pada' => $status === 'menunggu' ? null : now()->subDays(14),
        ]);
    }

    private function pembelian(User $user, Konser $konser, int $jumlah, string $status, $waktu, ?string $catatan = null): Pembelian
    {
        $p = Pembelian::create([
            'kode_pembelian' => Pembelian::buatKode(),
            'user_id' => $user->id,
            'konser_id' => $konser->id,
            'jumlah_tiket' => $jumlah,
            'harga_satuan' => $konser->harga,
            'total_harga' => $konser->harga * $jumlah,
            'status' => $status,
            'catatan_admin' => $catatan,
            'diverifikasi_pada' => $status === 'menunggu_verifikasi' ? null : $waktu->copy()->addHours(2),
        ]);
        $p->forceFill(['created_at' => $waktu, 'updated_at' => $waktu])->save();

        return $p;
    }

    private function pembayaran(Pembelian $pembelian, string $nama, string $bank, string $bukti, string $status, $waktu, ?string $catatan = null): void
    {
        $p = Pembayaran::create([
            'pembelian_id' => $pembelian->id,
            'nama_pengirim' => $nama,
            'bank_pengirim' => $bank,
            'jumlah_bayar' => $status === 'ditolak' ? $pembelian->total_harga - 50000 : $pembelian->total_harga,
            'tanggal_transfer' => $waktu->toDateString(),
            'bukti_pembayaran' => $this->salinGambar($bukti, 'bukti-pembayaran', 'local'),
            'status' => $status,
            'catatan_admin' => $catatan,
            'diverifikasi_pada' => $status === 'menunggu' ? null : $waktu->copy()->addHours(3),
        ]);
        $p->forceFill(['created_at' => $waktu, 'updated_at' => $waktu])->save();
    }

    /**
     * Salin gambar contoh dari database/seeders/assets ke disk penyimpanan
     * lalu kembalikan path relatifnya untuk disimpan di database.
     * - disk "public": poster & gambar pengumuman (boleh diakses siapa saja)
     * - disk "local" : kartu identitas & bukti transfer (privat)
     */
    private function salinGambar(string $file, string $folder, string $disk = 'public'): string
    {
        $tujuan = $folder.'/'.$file;
        Storage::disk($disk)->put($tujuan, File::get(database_path('seeders/assets/'.$file)));

        return $tujuan;
    }
}
