<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use App\Models\Author;
use App\Models\Member;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Author::factory()
            ->has(Book::factory()->count(5)) // كل مؤلف لديه 5 كتب
            ->count(10)
            ->create();
        Member::factory()->count(20)->create();
        // Borrowing::factory()->has(Member::factory())->has(Book::factory())->count(30)->create();

    }
}