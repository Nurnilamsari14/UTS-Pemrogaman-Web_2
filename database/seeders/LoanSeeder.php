<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        $members = Member::query()->get();

        if ($members->isEmpty()) {
            $members = Member::factory(10)->create();
        }

        $books = Book::query()->get();

        if ($books->isEmpty()) {
            $books = Book::factory(10)->create();
        }

        Loan::factory(20)->create([
            'member_id' => fn () => $members->random()->id,
            'book_id' => fn () => $books->random()->id,
        ]);
    }
}
