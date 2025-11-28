<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kodebarang' => strtoupper(fake()->bothify('PRD-####')),
            'namabarang' => fake()->words(3, true),
            'harga'      => fake()->numberBetween(10000, 2500000),
        ];
    }
}
