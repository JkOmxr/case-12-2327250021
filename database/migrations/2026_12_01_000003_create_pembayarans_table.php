<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel pembayarans menyimpan konfirmasi pembayaran (bukti transfer).
 * Satu pembelian bisa punya beberapa pembayaran jika bukti sebelumnya ditolak.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembelian_id')->constrained('pembelians')->cascadeOnDelete();
            $table->string('nama_pengirim');
            $table->string('bank_pengirim', 50);
            $table->unsignedInteger('jumlah_bayar');
            $table->date('tanggal_transfer');
            $table->string('bukti_pembayaran'); // path gambar bukti transfer
            $table->enum('status', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
