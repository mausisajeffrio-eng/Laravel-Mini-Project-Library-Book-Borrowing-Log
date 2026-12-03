<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Borrowing;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::orderBy('id')->take(10)->get();

        foreach ($books as $index => $book) {

            if ($index < 4) {
                // Returned
                $borrowedAt = now()->subDays(20);
                $dueDate = now()->subDays(10);
                $returnedAt = now()->subDays(5);
            } elseif ($index < 7) {
                // Borrowed
                $borrowedAt = now()->subDays(5);
                $dueDate = now()->addDays(9);
                $returnedAt = null;
            } else {
                // Overdue
                $borrowedAt = now()->subDays(20);
                $dueDate = now()->subDays(5);
                $returnedAt = null;
            }

            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => fake()->name(),
                'borrower_id_number' => fake()->unique()->numerify('2026-#####'),
                'borrowed_at' => $borrowedAt->toDateString(),
                'due_date' => $dueDate->toDateString(),
                'returned_at' => $returnedAt?->toDateString(),
            ]);

            // Decrease available copies for unreturned books
            if ($returnedAt === null) {
                $book->decrement('copies_available');
            }
        }
    }
}