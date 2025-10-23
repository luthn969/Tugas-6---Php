<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        Genre::insert([
            ['name' => 'Fantasy', 'description' => 'Stories with magical elements'],
            ['name' => 'Science Fiction', 'description' => 'Futuristic and scientific concepts'],
            ['name' => 'Mystery', 'description' => 'Crime and investigation stories'],
            ['name' => 'Romance', 'description' => 'Love and relationship-based stories'],
            ['name' => 'Drama', 'description' => 'Realistic emotional themes'],
        ]);
    }
}
