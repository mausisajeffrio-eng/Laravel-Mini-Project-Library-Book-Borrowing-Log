<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BorrowingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'borrower_name' => fake()->name(),
            'borrower_id_number' => fake()->unique()->numerify('2026-#####'),
            'borrowed_at' => now()->toDateString(),
            'due_date' => now()->addDays(14)->toDateString(),
            'returned_at' => null,
        ];
    }
}