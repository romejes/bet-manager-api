<?php

namespace BetManager\Catalog\Tests\Feature\CompetitionScope;

use BetManager\Catalog\Models\CompetitionScope;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ListCompetitionScopesTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.competition-scopes.index";
    }

    public function test_returns_200_and_competitions_scopes_with_pagination(): void
    {
        CompetitionScope::factory()->count(5)->create();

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
