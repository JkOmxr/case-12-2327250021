<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel pembelians menyimpan transaksi pembelian tiket.
 *
 * Alur status:
 * menunggu_verifikasi -> (admin terima) -> menunggu_pembayaran
 *                     -> (admin tolak)  -> ditolak
 * menunggu_pembayaran -> (pembeli upload bukti) -> verifikasi_pembayaran
 * verifikasi_pembayaran -> (admin terima bukti) -> lunas (e-tiket terbit)
 *                       -> (admin tolak bukti)  -> menunggu_pembayaran (upload ulang)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelians', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pembelian', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            // restrictOnDelete: konser yang sudah punya transaksi tidak boleh dihapus
            $table->foreignId('konser_id')->constrained('konsers')->restrictOnDelete();
            $table->unsignedTinyInteger('jumlah_tiket');
            $table->unsignedInteger('harga_satuan');
            $table->unsignedInteger('total_harga');
            $table->enum('status', [
                'menunggu_verifikasi',
                'ditolak',
                'menunggu_pembayaran',
                'verifikasi_pembayaran',
                'lunas',
            ])->default('menunggu_verifikasi');
            $table->text('catatan_admin')->nullable();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelians');
    }
};
