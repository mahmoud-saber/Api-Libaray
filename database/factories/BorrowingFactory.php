<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Borrowing>
 */
class BorrowingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'book_id' => \App\Models\Book::factory(),
            'member_id' => \App\Models\Member::factory(),
            'borrowed_date' => $this->faker->date(),
            'due_date' => $this->faker->date(),
            'returned_date' => null,
            'status' => $this->faker->randomElement(['borrowed', 'returned', 'overdue']),
        ];
    }
}
