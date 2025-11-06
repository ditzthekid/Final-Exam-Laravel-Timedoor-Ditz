<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;
use App\Models\Category;
use App\Models\Book;
use App\Models\Rating;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        $this->command->info('Seeding Authors...');
        Author::factory(1000)->create();

        $this->command->info('Seeding Categories...');
        Category::factory(3000)->create();

        $authorIds = Author::pluck('id')->toArray();
        $categoryIds = Category::pluck('id')->toArray();

        $this->command->info('Seeding Books (10 batches × 10,000)...');
        $batchSize = 10000;
        for ($i = 0; $i < 10; $i++) {
            Book::factory($batchSize)->create([
                'author_id' => fn() => $faker->randomElement($authorIds),
            ]);
            $this->command->info("Batch " . ($i + 1) . " / 10 books done");
        }

        $bookIds = Book::pluck('id')->toArray();

        $this->command->info('Seeding Ratings (10 batches × 50,000)...');
        $batchSize = 50000;
        for ($i = 0; $i < 10; $i++) {
            $ratings = [];
            for ($j = 0; $j < $batchSize; $j++) {
                $ratings[] = [
                    'book_id' => $faker->randomElement($bookIds),
                    'score' => $faker->numberBetween(1, 10),
                    'comment' => $faker->sentence(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            DB::table('ratings')->insert($ratings);
            $this->command->info("Batch " . ($i + 1) . " / 10 ratings done");
        }

        $this->command->info('Database seeding complete!');
    }
}