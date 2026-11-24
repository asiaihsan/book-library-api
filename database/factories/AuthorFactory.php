<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Creates fake authors for seeding and tests.
 *
 * @extends Factory<\App\Models\Author>
 */
class AuthorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'country' => fake()->country(),
            'bio' => fake()->paragraph(),
        ];
    }
}
