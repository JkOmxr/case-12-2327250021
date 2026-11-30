<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Pengumuman extends Model
{
    use HasFactory;

    // Ditulis eksplisit karena Laravel akan mengubah "pengumuman" menjadi "pengumumen".
    protected $table = 'pengumumans';

    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'gambar',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function gambarUrl(): ?string
    {
        return $this->gambar ? Storage::url($this->gambar) : null;
    }
}
