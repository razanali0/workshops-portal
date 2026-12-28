<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class WorkshopFactory extends Factory
{
    public function definition(): array
    {
        $category = fake()->randomElement(['Web Development', 'UI/UX Design', 'Cybersecurity', 'Data Science']);

        return [
            'title' => $category . ' Workshop: ' . ucfirst(fake()->words(3, true)),
            'category' => $category,
            'trainer' => fake()->name(),
            'date' => fake()->dateTimeBetween('+1 week', '+3 months')->format('Y-m-d'),
            'seats' => fake()->numberBetween(0, 30),
            'location' => 'IT Faculty - Lab ' . fake()->numberBetween(1, 4),
            'description' => fake()->paragraph(3),
        ];
    }
}