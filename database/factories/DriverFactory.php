<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DriverFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'       => fake()->name(),
            'mobile'     => fake()->unique()->numerify('9#########'),
            'gender'     => fake()->randomElement(['male', 'female']),
            'email'      => fake()->unique()->safeEmail(),
            'address'    => fake()->address(),
            'status'     => 'active',
            'created_by' => 1,
        ];
    }
}
