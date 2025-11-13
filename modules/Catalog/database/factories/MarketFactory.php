<?php

namespace BetManager\Catalog\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MarketFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \BetManager\Catalog\Models\Market::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            "name" => $this->faker->word()
        ];
    }
}

