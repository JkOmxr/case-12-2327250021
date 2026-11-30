<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Konser extends Model
{
    use HasFactory;

    protected $table = 'konsers';

    protected $fillable = [
        'nama_konser',
        'artis',
        'deskripsi',
        'lokasi',
        'kota',
        'waktu_mulai',
        'harga',
        'kuota',
        'poster',
        'video_url',
        'status_penjualan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_mulai' => 'datetime',
            'harga' => 'integer',
            'kuota' => 'integer',
        ];
    }

    public function pembelians(): HasMany
    {
        return $this->hasMany(Pembelian::class);
    }

    /**
     * Tambahkan kolom "tiket_terpakai" (jumlah tiket yang sudah dipesan dan
     * tidak ditolak) dengan satu query, supaya daftar konser tidak N+1.
     */
    public function scopeDenganTiketTerpakai(Builder $query): Builder
    {
        return $query->withSum(
            ['pembelians as tiket_terpakai' => fn ($q) => $q->where('status', '!=', 'ditolak')],
            'jumlah_tiket'
        );
    }

    /** Konser yang masih bisa dibeli: penjualan dibuka dan belum lewat waktunya. */
    public function scopeTersedia(Builder $query): Builder
    {
        return $query->where('status_penjualan', 'dibuka')->where('waktu_mulai', '>', now());
    }

    public function tiketTerpakai(): int
    {
        if (array_key_exists('tiket_terpakai', $this->attributes)) {
            return (int) $this->attributes['tiket_terpakai'];
        }

        return (int) $this->pembelians()->where('status', '!=', 'ditolak')->sum('jumlah_tiket');
    }

    public function sisaKuota(): int
    {
        return max(0, $this->kuota - $this->tiketTerpakai());
    }

    public function bisaDibeli(): bool
    {
        return $this->status_penjualan === 'dibuka'
            && $this->waktu_mulai->isFuture()
            && $this->sisaKuota() > 0;
    }

    public function posterUrl(): string
    {
        return $this->poster ? Storage::url($this->poster) : asset('images/poster-default.jpg');
    }

    /**
     * Ubah link YouTube (watch?v=, youtu.be/, shorts/, embed/) menjadi link embed.
     */
    public function youtubeEmbedUrl(): ?string
    {
        if (! $this->video_url) {
            return null;
        }

        $pola = '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~';

        return preg_match($pola, $this->video_url, $cocok)
            ? 'https://www.youtube-nocookie.com/embed/'.$cocok[1]
            : null;
    }
}
