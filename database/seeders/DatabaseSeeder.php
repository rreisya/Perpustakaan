<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\AuthorModel::factory(10)->create();
        \App\Models\Publisher::factory(10)->create();
        \App\Models\Category::factory(10)->create();
        \App\Models\Shelf::factory(10)->create();
    }
}
