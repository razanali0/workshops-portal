<?php

namespace Database\Factories;

use App\Models\Workshop;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Workshop>
 */
class WorkshopFactory extends Factory
{
    public function definition(): array
    {
        $category = fake()->randomElement(Workshop::CATEGORIES);
        $location = fake()->randomElement(array_keys(Workshop::locations()));

        return [
            'title' => $category.' Workshop: '.ucfirst(fake()->words(3, true)),
            'category' => $category,
            'trainer' => fake()->name(),
            'date' => fake()->dateTimeBetween('+1 week', '+3 months')->format('Y-m-d'),
            // Never more seats than the chosen room allows (labs 25, halls 50)
            'seats' => fake()->numberBetween(0, Workshop::maxSeatsFor($location)),
            'location' => $location,
            'description' => fake()->paragraph(3),
        ];
    }
}
