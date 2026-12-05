<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories=Category::pluck('id');

        Book::factory()->count(10)->create()->each(function($book) use ($categories){
            $book->categories()->attach(
                $categories->random(rand(1,3))
            );
        });
    }
}
