<?php

namespace Database\Factories;


use Illuminate\Database\Eloquent\Factories\Factory;


class BookFactory extends Factory
{
        public function definition(): array {
            return [
                'title' => fake()->sentence(3),
                'author' => fake()->name(),
                'isbn' => fake()->unique()->numerify('#############'),
                'category' => fake()->randomElement([
                    'Fiction',
                    'Science',
                    'IT',
                    'History',
                    'Fantasy',
                    'Mystery',
                    'Romance',           
                ]),
                'copies_available' => fake()->numberBetween(1, 10),
            ];
        }
}
