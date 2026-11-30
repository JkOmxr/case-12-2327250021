<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    /** Label & warna badge untuk status pendaftaran akun */
    public const STATUS_AKUN = [
        'menunggu' => ['label' => 'Menunggu verifikasi', 'warna' => 'warning'],
        'diterima' => ['label' => 'Diterima', 'warna' => 'success'],
        'ditolak' => ['label' => 'Ditolak', 'warna' => 'danger'],
    ];

    protected $fillable = [
        'name',
        'email',
        'no_hp',
        'password',
        'role',
        'foto_identitas',
        'status_akun',
        'catatan_verifikasi',
        'diverifikasi_pada',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'diverifikasi_pada' => 'datetime',
        ];
    }

    // ---------- Relasi ----------

    public function pembelians(): HasMany
    {
        return $this->hasMany(Pembelian::class);
    }

    public function pengumumans(): HasMany
    {
        return $this->hasMany(Pengumuman::class);
    }

    // ---------- Helper role & status ----------

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPembeli(): bool
    {
        return $this->role === 'pembeli';
    }

    public function akunDiterima(): bool
    {
        return $this->status_akun === 'diterima';
    }

    public function statusAkunLabel(): string
    {
        return self::STATUS_AKUN[$this->status_akun]['label'] ?? $this->status_akun;
    }

    public function statusAkunWarna(): string
    {
        return self::STATUS_AKUN[$this->status_akun]['warna'] ?? 'secondary';
    }

    public function fotoIdentitasUrl(): ?string
    {
        return $this->foto_identitas ? Storage::url($this->foto_identitas) : null;
    }
}
