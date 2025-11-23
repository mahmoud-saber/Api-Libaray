<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'author_id' => \App\Models\Author::factory(),
            'published_at' => $this->faker->date(),
            'genre' => $this->faker->randomElement(['Fiction', 'Non-Fiction', 'Science Fiction', 'Fantasy', 'Biography', 'History']),
            'isbn' => $this->faker->unique()->isbn13(),
            'description' => $this->faker->paragraph(),
            'total_copies' => $this->faker->numberBetween(1, 20),
            'available_copies' => $this->faker->numberBetween(1, 20),
            'cover_image' => $this->faker->imageUrl(200, 300, 'books', true),
            'price' => $this->faker->randomFloat(2, 5, 100),
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
