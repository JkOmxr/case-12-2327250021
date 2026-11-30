<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel users menyimpan akun Admin dan Pembeli.
 * Akun pembeli baru berstatus "menunggu" sampai diverifikasi admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('no_hp', 20)->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'pembeli'])->default('pembeli');

            // Data pendaftaran yang diverifikasi admin
            $table->string('foto_identitas')->nullable(); // path foto KTP/kartu pelajar
            $table->enum('status_akun', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
            $table->text('catatan_verifikasi')->nullable(); // alasan jika ditolak
            $table->timestamp('diverifikasi_pada')->nullable();

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
