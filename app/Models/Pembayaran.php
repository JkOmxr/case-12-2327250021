<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';

    public const STATUS = [
        'menunggu' => ['label' => 'Menunggu verifikasi', 'warna' => 'warning'],
        'diterima' => ['label' => 'Diterima', 'warna' => 'success'],
        'ditolak' => ['label' => 'Ditolak', 'warna' => 'danger'],
    ];

    /** Rekening tujuan transfer yang ditampilkan ke pembeli */
    public const REKENING_TUJUAN = [
        ['bank' => 'BCA', 'nomor' => '8100 2233 44', 'atas_nama' => 'PT TiketMusi Nusantara'],
        ['bank' => 'BRI', 'nomor' => '0123 01 000456 30 7', 'atas_nama' => 'PT TiketMusi Nusantara'],
    ];

    protected $fillable = [
        'pembelian_id',
        'nama_pengirim',
        'bank_pengirim',
        'jumlah_bayar',
        'tanggal_transfer',
        'bukti_pembayaran',
        'status',
        'catatan_admin',
        'diverifikasi_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transfer' => 'date',
            'diverifikasi_pada' => 'datetime',
            'jumlah_bayar' => 'integer',
        ];
    }

    public function pembelian(): BelongsTo
    {
        return $this->belongsTo(Pembelian::class);
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status]['label'] ?? $this->status;
    }

    public function statusWarna(): string
    {
        return self::STATUS[$this->status]['warna'] ?? 'secondary';
    }

    public function buktiUrl(): string
    {
        return Storage::url($this->bukti_pembayaran);
    }
}
