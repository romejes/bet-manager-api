<?php

namespace BetManager\Catalog\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CompetitionScopeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \BetManager\Catalog\Models\CompetitionScope::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            "name" => $this->faker->word
        ];
    }
}

