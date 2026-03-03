<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shelf>
 */
class ShelfFactory extends Factory
{
    public function definition(): array
    {
        return [
            'shelf_id' => $this->faker->uuid(),
            'shelf_code' => strtoupper($this->faker->bothify('R-###')),
            'shelf_location' => $this->faker->city(),
        ];
    }
}
