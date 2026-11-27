<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_anggota' => fake()->name(),
            'alamat' => fake()->address(),
            'nomor_telepon' => fake()->numerify('08##########'),
            'email' => fake()->unique()->safeEmail(),
            'tanggal_daftar' => fake()->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'status_anggota' => fake()->randomElement(['Aktif', 'Tidak Aktif']),
        ];
    }
}
