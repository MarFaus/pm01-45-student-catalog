<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'group_name' => 'ИС-' . fake()->numberBetween(21, 24),
            'email' => fake()->unique()->safeEmail(),
        ];
    }
}
