<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel konsers menyimpan data konser yang tiketnya dijual.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsers', function (Blueprint $table) {
            $table->id();
            $table->string('nama_konser');
            $table->string('artis');
            $table->text('deskripsi');
            $table->string('lokasi');               // nama venue
            $table->string('kota', 100);
            $table->dateTime('waktu_mulai');
            $table->unsignedInteger('harga');       // harga per tiket (Rupiah)
            $table->unsignedInteger('kuota');       // jumlah tiket yang dijual
            $table->string('poster')->nullable();   // gambar poster (multimedia)
            $table->string('video_url')->nullable(); // link YouTube teaser (multimedia)
            $table->enum('status_penjualan', ['dibuka', 'ditutup'])->default('dibuka');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsers');
    }
};
