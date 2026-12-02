<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Pembelian extends Model
{
    use HasFactory;

    protected $table = 'pembelians';

    /** Maksimal tiket dalam satu transaksi */
    public const MAKS_TIKET = 4;

    /** Label & warna badge untuk setiap status pembelian */
    public const STATUS = [
        'menunggu_verifikasi' => ['label' => 'Menunggu verifikasi pembelian', 'warna' => 'warning'],
        'ditolak' => ['label' => 'Pembelian ditolak', 'warna' => 'danger'],
        'menunggu_pembayaran' => ['label' => 'Menunggu pembayaran', 'warna' => 'info'],
        'verifikasi_pembayaran' => ['label' => 'Pembayaran sedang diverifikasi', 'warna' => 'primary'],
        'lunas' => ['label' => 'Lunas, e-tiket terbit', 'warna' => 'success'],
    ];

    protected $fillable = [
        'kode_pembelian',
        'user_id',
        'konser_id',
        'jumlah_tiket',
        'harga_satuan',
        'total_harga',
        'status',
        'catatan_admin',
        'diverifikasi_pada',
    ];

    protected function casts(): array
    {
        return [
            'diverifikasi_pada' => 'datetime',
            'jumlah_tiket' => 'integer',
            'harga_satuan' => 'integer',
            'total_harga' => 'integer',
        ];
    }

    // ---------- Relasi ----------

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function konser(): BelongsTo
    {
        return $this->belongsTo(Konser::class);
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class)->latest();
    }

    public function pembayaranTerakhir(): HasOne
    {
        return $this->hasOne(Pembayaran::class)->latestOfMany();
    }

    // ---------- Helper ----------

    public static function buatKode(): string
    {
        do {
            $kode = 'TKT-'.now()->format('ymd').'-'.strtoupper(Str::random(5));
        } while (self::where('kode_pembelian', $kode)->exists());

        return $kode;
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status]['label'] ?? $this->status;
    }

    public function statusWarna(): string
    {
        return self::STATUS[$this->status]['warna'] ?? 'secondary';
    }

    public function bisaBayar(): bool
    {
        return $this->status === 'menunggu_pembayaran';
    }

    public function sudahLunas(): bool
    {
        return $this->status === 'lunas';
    }
}
