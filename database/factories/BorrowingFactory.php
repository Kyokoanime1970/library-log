<?php

namespace Database\Factories;

use App\Models\book;
use Illuminate\Database\Eloquent\Factories\Factory;


class BorrowingFactory extends Factory
{
        public function definition(): array {
            return [
            'book_id' => Book::factory(),
            'borrower_name' => fake()->name(),
            'borrower_id_number' => fake()->unique()->numerify('2026-#####'),
            'borrowed_at' => fake()->dateTimeBetween('-30 days', '-1 day')->format('Y-m-d'),
            'due_date' => fake()->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d'),
            'returned_at' => null,
            ];
        }
}
