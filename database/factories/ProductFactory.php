<?php

namespace Database\Factories;

use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'        => fake()->words(3, true),
            'code'        => 'PRD-' . strtoupper(fake()->unique()->bothify('###??')),
            'category_id' => ProductCategory::inRandomOrder()->first()?->id,
            'description' => fake()->sentence(),
            'price'       => fake()->randomFloat(2, 20, 500),
            'status'      => 'active',
            'created_by'  => 1,
        ];
    }
}
