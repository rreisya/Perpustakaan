<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AuthorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        return [
            'author_id' => (string) Str::uuid(),
            'author_name' => fake()->name(),
            'author_description' => fake()->text(150),
            // created_at dan updated_at dikelola otomatis oleh Laravel
        ];
    }
}