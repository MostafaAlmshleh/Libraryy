<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors = [
            ['name' => 'سامي'],
            ['name' => 'رامي'],
            ['name' => 'تالا'],
            ['name' => 'محمد'],
        ];
        Author::insert($authors);
    }
}
