<?php

namespace BetManager\Catalog\Tests\Feature\Competition;

use BetManager\Catalog\Models\Competition;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ListCompetitionsTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.competitions.index";
    }

    public function test_returns_200_and_competitions_with_pagination(): void
    {
        Competition::factory()->count(5)->create();

        $url = route($this->routeName);
        $response = $this->getJson($url);

        $response->assertOk()
            ->assertJsonCount(5, "data")
            ->assertJsonStructure([
                "data",
                "meta"
            ]);
    }
}
