<?php

namespace Database\Factories;

use App\Models\Pengguna;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<Pengguna>
 */
class UserFactory extends Factory
{
    protected $model = Pengguna::class;

    protected static ?string $password;

    public function definition(): array
    {
        return [
            'nama_pengguna' => fake()->name(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password123'),
            'level_akses' => 'gudang',
            'status_akun' => 'aktif',
            'remember_token' => Str::random(10),
        ];
    }

    public function owner(): static
    {
        return $this->state(fn () => ['level_akses' => 'owner']);
    }

    public function gudang(): static
    {
        return $this->state(fn () => ['level_akses' => 'gudang']);
    }
}
