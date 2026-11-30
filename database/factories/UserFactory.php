<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'no_hp' => '08'.fake()->numerify('##########'),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'pembeli',
            'status_akun' => 'diterima',
            'diverifikasi_pada' => now(),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => 'admin', 'status_akun' => 'diterima']);
    }

    public function menunggu(): static
    {
        return $this->state(fn () => ['status_akun' => 'menunggu', 'diverifikasi_pada' => null]);
    }

    public function ditolak(): static
    {
        return $this->state(fn () => ['status_akun' => 'ditolak', 'catatan_verifikasi' => 'Foto identitas tidak jelas.']);
    }
}
