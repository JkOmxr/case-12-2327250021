<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Konser>
 */
class KonserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_konser' => 'Konser '.fake()->words(2, true),
            'artis' => fake()->name(),
            'deskripsi' => fake()->paragraph(),
            'lokasi' => 'Gedung Kesenian',
            'kota' => 'Palembang',
            'waktu_mulai' => now()->addMonth(),
            'harga' => 100000,
            'kuota' => 100,
            'status_penjualan' => 'dibuka',
        ];
    }
}
