<?php

namespace BetManager\Catalog\Database\Factories;

use BetManager\Catalog\Models\CompetitionScope;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompetitionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \BetManager\Catalog\Models\Competition::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            "name" => $this->faker->word(),
            "competition_scope_id" => fn() => CompetitionScope::factory()->create()
        ];
    }
}

