<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{

    public function run(): void
    {
        for($i = 0; $i < 4; $i++){
            $book = Book::where('copies_available', '>', 0)->inRandomOrder()->firstOrFail();
            Borrowing::factory()->create([
                'book_id' => $book->id,
                'borrowed_at' => now()->subDays(30)->toDateString(),
                'due_date' => now()->subDays(20)->toDateString(),
                'returned_at' => now()->subDays(15)->toDateString(),
            ]);
        }

          for ($i = 0; $i < 3; $i++) {

            $book = Book::where('copies_available', '>', 0)
                ->inRandomOrder()
                ->firstOrFail();

            Borrowing::factory()->create([
                'book_id' => $book->id,
                'borrowed_at' => now()->subDays(3)->toDateString(),
                'due_date' => now()->addDays(7)->toDateString(),
                'returned_at' => null,
            ]);

            $book->decrement('copies_available');
        }

           for ($i = 0; $i < 3; $i++) {

            $book = Book::where('copies_available', '>', 0)
                ->inRandomOrder()
                ->firstOrFail();

            Borrowing::factory()->create([
                'book_id' => $book->id,
                'borrowed_at' => now()->subDays(20)->toDateString(),
                'due_date' => now()->subDays(5)->toDateString(),
                'returned_at' => null,
            ]);

            $book->decrement('copies_available');
        }
    }
}
