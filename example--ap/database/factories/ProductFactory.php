<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name'        => ucwords(fake()->words(3, true)),
            'sku'         => strtoupper(fake()->unique()->bothify('SKU-####-??')),
            'description' => fake()->sentence(),
            'price'       => fake()->numberBetween(50, 3000) * 1000,
            'stock'       => fake()->numberBetween(5, 50),
        ];
    }
}
