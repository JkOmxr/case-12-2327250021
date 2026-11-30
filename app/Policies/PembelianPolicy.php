<?php

namespace App\Policies;

use App\Models\Pembelian;
use App\Models\User;

/**
 * Policy ini otomatis dipakai Laravel untuk model Pembelian (karena nama kelasnya cocok).
 * Pembeli hanya boleh melihat pembelian miliknya sendiri; admin boleh melihat semua.
 */
class PembelianPolicy
{
    public function view(User $user, Pembelian $pembelian): bool
    {
        return $user->isAdmin() || $pembelian->user_id === $user->id;
    }
}
