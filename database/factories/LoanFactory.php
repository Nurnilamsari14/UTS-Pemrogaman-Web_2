<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'member_id' => Member::factory(),
            'book_id' => Book::factory(),
            'tanggal_pinjam' => fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d'),
            'tanggal_jatuh_tempo' => fake()->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d'),
            'tanggal_kembali' => fake()->optional()->dateTimeBetween('-1 month', 'now')?->format('Y-m-d'),
            'status_peminjaman' => fake()->randomElement(['Dipinjam', 'Dikembalikan', 'Terlambat']),
            'denda' => fake()->randomFloat(2, 0, 50000),
            'keterangan' => fake()->optional()->sentence(),
        ];
    }
}
