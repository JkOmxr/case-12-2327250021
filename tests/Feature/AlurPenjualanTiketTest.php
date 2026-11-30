<?php

namespace Tests\Feature;

use App\Models\Konser;
use App\Models\Pembayaran;
use App\Models\Pembelian;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Pengujian alur utama aplikasi (otomatis).
 * Jalankan: php artisan test
 */
class AlurPenjualanTiketTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('local');
    }

    public function test_halaman_publik_dapat_dibuka(): void
    {
        $konser = Konser::factory()->create();

        $this->get('/')->assertOk()->assertSee($konser->nama_konser);
        $this->get(route('konser.show', $konser))->assertOk()->assertSee($konser->artis);
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_pendaftaran_akun_baru_berstatus_menunggu(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Pembeli Baru',
            'email' => 'baru@contoh.test',
            'no_hp' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'foto_identitas' => UploadedFile::fake()->image('ktp.jpg'),
        ])->assertRedirect(route('pembeli.akun.status'));

        $user = User::where('email', 'baru@contoh.test')->first();
        $this->assertSame('menunggu', $user->status_akun);
        $this->assertSame('pembeli', $user->role);
        Storage::disk('local')->assertExists($user->foto_identitas);
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_admin_dan_pembeli_diarahkan_ke_dashboard_masing_masing(): void
    {
        $admin = User::factory()->admin()->create();
        $pembeli = User::factory()->create();

        $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post(route('logout'));

        $this->post(route('login.store'), ['email' => $pembeli->email, 'password' => 'password'])
            ->assertRedirect(route('pembeli.dashboard'));
    }

    public function test_login_dengan_password_salah_ditolak(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_akun_yang_belum_diterima_tidak_bisa_membeli_tiket(): void
    {
        $user = User::factory()->menunggu()->create();
        $konser = Konser::factory()->create();

        $this->actingAs($user)->get(route('pembeli.pembelian.create', $konser))
            ->assertRedirect(route('pembeli.akun.status'));
        $this->actingAs($user)->post(route('pembeli.pembelian.store', $konser), ['jumlah_tiket' => 1, 'setuju' => 1])
            ->assertRedirect(route('pembeli.akun.status'));

        $this->assertDatabaseCount('pembelians', 0);
    }

    public function test_admin_memverifikasi_pendaftaran_akun(): void
    {
        $admin = User::factory()->admin()->create();
        $calon = User::factory()->menunggu()->create();
        $calon2 = User::factory()->menunggu()->create();

        $this->actingAs($admin)->patch(route('admin.akun.verifikasi', $calon), ['aksi' => 'terima'])
            ->assertRedirect(route('admin.akun.index'));
        $this->assertSame('diterima', $calon->fresh()->status_akun);

        // Menolak wajib disertai catatan
        $this->actingAs($admin)->patch(route('admin.akun.verifikasi', $calon2), ['aksi' => 'tolak'])
            ->assertSessionHasErrors('catatan');
        $this->actingAs($admin)->patch(route('admin.akun.verifikasi', $calon2), ['aksi' => 'tolak', 'catatan' => 'Foto buram'])
            ->assertRedirect();
        $this->assertSame('ditolak', $calon2->fresh()->status_akun);
    }

    public function test_pembeli_yang_ditolak_bisa_mengajukan_ulang(): void
    {
        $user = User::factory()->ditolak()->create();

        $this->actingAs($user)->put(route('pembeli.akun.ajukan-ulang'), [
            'name' => 'Nama Diperbaiki',
            'no_hp' => '081298765432',
            'foto_identitas' => UploadedFile::fake()->image('ktp-baru.jpg'),
        ])->assertRedirect();

        $this->assertSame('menunggu', $user->fresh()->status_akun);
        $this->assertNull($user->fresh()->catatan_verifikasi);
    }

    public function test_alur_lengkap_beli_verifikasi_bayar_sampai_e_tiket(): void
    {
        $admin = User::factory()->admin()->create();
        $pembeli = User::factory()->create();
        $konser = Konser::factory()->create(['harga' => 200000, 'kuota' => 10]);

        // 1. Pembeli membeli 2 tiket
        $this->actingAs($pembeli)->post(route('pembeli.pembelian.store', $konser), ['jumlah_tiket' => 2, 'setuju' => 1]);
        $pembelian = Pembelian::first();
        $this->assertSame('menunggu_verifikasi', $pembelian->status);
        $this->assertSame(400000, $pembelian->total_harga);
        $this->assertSame(8, $konser->fresh()->sisaKuota());

        // Belum bisa bayar sebelum diverifikasi
        $this->actingAs($pembeli)->post(route('pembeli.pembayaran.store', $pembelian), $this->dataBayar(400000))
            ->assertSessionHas('error');

        // 2. Admin menerima pembelian
        $this->actingAs($admin)->patch(route('admin.pembelian.verifikasi', $pembelian), ['aksi' => 'terima']);
        $this->assertSame('menunggu_pembayaran', $pembelian->fresh()->status);

        // 3. Pembeli mengunggah bukti bayar
        $this->actingAs($pembeli)->post(route('pembeli.pembayaran.store', $pembelian), $this->dataBayar(400000))
            ->assertSessionHas('success');
        $this->assertSame('verifikasi_pembayaran', $pembelian->fresh()->status);
        $pembayaran = Pembayaran::first();
        Storage::disk('local')->assertExists($pembayaran->bukti_pembayaran);

        // E-tiket belum terbit
        $this->actingAs($pembeli)->get(route('pembeli.pembelian.tiket', $pembelian))
            ->assertRedirect(route('pembeli.pembelian.show', $pembelian));

        // 4. Admin menerima pembayaran -> lunas
        $this->actingAs($admin)->patch(route('admin.pembayaran.verifikasi', $pembayaran), ['aksi' => 'terima']);
        $this->assertSame('lunas', $pembelian->fresh()->status);
        $this->assertSame('diterima', $pembayaran->fresh()->status);

        // 5. E-tiket dapat dibuka
        $this->actingAs($pembeli)->get(route('pembeli.pembelian.tiket', $pembelian))
            ->assertOk()->assertSee($pembelian->kode_pembelian);
    }

    public function test_pembayaran_ditolak_membuat_pembeli_bisa_unggah_ulang(): void
    {
        $admin = User::factory()->admin()->create();
        $pembeli = User::factory()->create();
        $pembelian = $this->buatPembelian($pembeli, 'menunggu_pembayaran');

        $this->actingAs($pembeli)->post(route('pembeli.pembayaran.store', $pembelian), $this->dataBayar(1000));
        $pembayaran = Pembayaran::first();

        $this->actingAs($admin)->patch(route('admin.pembayaran.verifikasi', $pembayaran), ['aksi' => 'tolak', 'catatan' => 'Nominal kurang']);
        $this->assertSame('ditolak', $pembayaran->fresh()->status);
        $this->assertSame('menunggu_pembayaran', $pembelian->fresh()->status);

        $this->actingAs($pembeli)->post(route('pembeli.pembayaran.store', $pembelian), $this->dataBayar($pembelian->total_harga))
            ->assertSessionHas('success');
        $this->assertSame(2, $pembelian->pembayarans()->count());
    }

    public function test_pembelian_ditolak_mengembalikan_kuota(): void
    {
        $admin = User::factory()->admin()->create();
        $konser = Konser::factory()->create(['kuota' => 5]);
        $pembelian = $this->buatPembelian(User::factory()->create(), 'menunggu_verifikasi', $konser, 3);

        $this->assertSame(2, $konser->fresh()->sisaKuota());
        $this->actingAs($admin)->patch(route('admin.pembelian.verifikasi', $pembelian), ['aksi' => 'tolak', 'catatan' => 'Data tidak valid']);
        $this->assertSame(5, $konser->fresh()->sisaKuota());
    }

    public function test_pembelian_tidak_boleh_melebihi_sisa_kuota_atau_batas_transaksi(): void
    {
        $pembeli = User::factory()->create();
        $konser = Konser::factory()->create(['kuota' => 3]);

        $this->actingAs($pembeli)->post(route('pembeli.pembelian.store', $konser), ['jumlah_tiket' => 4, 'setuju' => 1])
            ->assertSessionHasErrors('jumlah_tiket');
        $this->actingAs($pembeli)->post(route('pembeli.pembelian.store', $konser), ['jumlah_tiket' => 6, 'setuju' => 1])
            ->assertSessionHasErrors('jumlah_tiket');
        $this->assertDatabaseCount('pembelians', 0);
    }

    public function test_konser_ditutup_tidak_bisa_dibeli(): void
    {
        $konser = Konser::factory()->create(['status_penjualan' => 'ditutup']);

        $this->actingAs(User::factory()->create())
            ->post(route('pembeli.pembelian.store', $konser), ['jumlah_tiket' => 1, 'setuju' => 1])
            ->assertSessionHasErrors('jumlah_tiket');
    }

    public function test_otorisasi_halaman_dan_data(): void
    {
        $pembeli = User::factory()->create();
        $orangLain = User::factory()->create();
        $pembelianOrangLain = $this->buatPembelian($orangLain, 'menunggu_pembayaran');

        // Tamu diarahkan ke login
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('pembeli.dashboard'))->assertRedirect(route('login'));

        // Pembeli tidak boleh membuka halaman admin
        $this->actingAs($pembeli)->get(route('admin.dashboard'))->assertForbidden();

        // Pembeli tidak boleh melihat / membayar pembelian milik orang lain
        $this->actingAs($pembeli)->get(route('pembeli.pembelian.show', $pembelianOrangLain))->assertForbidden();
        $this->actingAs($pembeli)->post(route('pembeli.pembayaran.store', $pembelianOrangLain), $this->dataBayar(1))->assertForbidden();

        // Admin tidak boleh masuk menu pembeli
        $this->actingAs(User::factory()->admin()->create())->get(route('pembeli.dashboard'))->assertForbidden();
    }

    public function test_admin_mengelola_pengumuman(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.pengumuman.store'), [
            'judul' => 'Open gate jam 17.00',
            'isi' => 'Datang lebih awal.',
            'gambar' => UploadedFile::fake()->image('banner.jpg', 1200, 500),
        ])->assertRedirect(route('admin.pengumuman.index'));

        $p = Pengumuman::first();
        Storage::disk('public')->assertExists($p->gambar);

        $this->actingAs($admin)->put(route('admin.pengumuman.update', $p), ['judul' => 'Open gate jam 16.00', 'isi' => 'Diubah.'])
            ->assertRedirect();
        $this->assertSame('Open gate jam 16.00', $p->fresh()->judul);

        // Pembeli dapat melihat pengumuman
        $this->actingAs(User::factory()->menunggu()->create())
            ->get(route('pembeli.pengumuman.show', $p))->assertOk()->assertSee('Open gate jam 16.00');

        $this->actingAs($admin)->delete(route('admin.pengumuman.destroy', $p))->assertRedirect();
        $this->assertDatabaseCount('pengumumans', 0);
        Storage::disk('public')->assertMissing($p->gambar);
    }

    public function test_konser_yang_sudah_punya_transaksi_tidak_bisa_dihapus(): void
    {
        $admin = User::factory()->admin()->create();
        $pembelian = $this->buatPembelian(User::factory()->create(), 'lunas');

        $this->actingAs($admin)->delete(route('admin.konser.destroy', $pembelian->konser))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('konsers', ['id' => $pembelian->konser_id]);
    }

    public function test_semua_halaman_tampil_dengan_data_demo(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->first();
        $rina = User::where('email', 'pembeli@tiketmusi.test')->first();

        foreach (['admin.dashboard', 'admin.akun.index', 'admin.pembelian.index', 'admin.pembayaran.index',
            'admin.pengumuman.index', 'admin.pengumuman.create', 'admin.konser.index', 'admin.konser.create', 'admin.status-sistem'] as $r) {
            $this->actingAs($admin)->get(route($r))->assertOk();
        }
        foreach (['semua', 'diterima', 'ditolak'] as $s) {
            $this->actingAs($admin)->get(route('admin.akun.index', ['status' => $s]))->assertOk();
        }
        $this->actingAs($admin)->get(route('admin.akun.show', $rina))->assertOk();
        $this->actingAs($admin)->get(route('admin.akun.identitas', $rina))->assertOk();
        foreach (Pembelian::all() as $p) {
            $this->actingAs($admin)->get(route('admin.pembelian.show', $p))->assertOk();
        }
        foreach (Pembayaran::all() as $b) {
            $this->actingAs($admin)->get(route('admin.pembayaran.show', $b))->assertOk();
            $this->actingAs($admin)->get(route('admin.pembayaran.bukti', $b))->assertOk();
        }
        $this->actingAs($admin)->get(route('admin.konser.edit', Konser::first()))->assertOk();
        $this->actingAs($admin)->get(route('admin.pengumuman.edit', Pengumuman::first()))->assertOk();

        foreach (['pembeli.dashboard', 'pembeli.akun.status', 'pembeli.pembelian.index', 'pembeli.pengumuman.index'] as $r) {
            $this->actingAs($rina)->get(route($r))->assertOk();
        }
        foreach ($rina->pembelians as $p) {
            $this->actingAs($rina)->get(route('pembeli.pembelian.show', $p))->assertOk();
        }
        $this->actingAs($rina)->get(route('pembeli.pembelian.create', Konser::first()))->assertOk();
        $this->actingAs($rina)->get(route('pembeli.pengumuman.show', Pengumuman::first()))->assertOk();

        foreach (User::whereIn('status_akun', ['menunggu', 'ditolak'])->get() as $u) {
            $this->actingAs($u)->get(route('pembeli.dashboard'))->assertOk();
            $this->actingAs($u)->get(route('pembeli.akun.status'))->assertOk();
        }
    }

    // ---------- Helper ----------

    private function buatPembelian(User $user, string $status, ?Konser $konser = null, int $jumlah = 1): Pembelian
    {
        $konser ??= Konser::factory()->create();

        return Pembelian::create([
            'kode_pembelian' => Pembelian::buatKode(),
            'user_id' => $user->id,
            'konser_id' => $konser->id,
            'jumlah_tiket' => $jumlah,
            'harga_satuan' => $konser->harga,
            'total_harga' => $konser->harga * $jumlah,
            'status' => $status,
        ]);
    }

    private function dataBayar(int $jumlah): array
    {
        return [
            'nama_pengirim' => 'Pembeli Uji',
            'bank_pengirim' => 'BCA',
            'jumlah_bayar' => $jumlah,
            'tanggal_transfer' => now()->toDateString(),
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti.jpg'),
        ];
    }
}
