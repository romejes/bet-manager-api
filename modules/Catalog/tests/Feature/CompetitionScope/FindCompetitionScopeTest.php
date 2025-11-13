<?php

namespace BetManager\Catalog\Tests\Feature\CompetitionScope;

use BetManager\Catalog\Models\CompetitionScope;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FindCompetitionScopeTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.competition-scopes.show";
    }

    public function test_returns_200_when_competition_scope_was_found(): void
    {
        $competitionScope = CompetitionScope::factory()->create();

        $url = route($this->routeName, ["competition_scope_id" => $competitionScope->id]);
        $response = $this->getJson($url);

        $response->assertOk()
            ->assertJson([
                "data" => [
                    "id" => $competitionScope->id,
                    "name" => $competitionScope->name
                ]
            ]);
    }

    public function test_returns_404_when_competition_scope_was_not_found(): void
    {
        $competitionScopeId = 1;

        $url = route($this->routeName, ["competition_scope_id" => $competitionScopeId]);
        $response = $this->getJson($url);

        $response->assertNotFound();
    }
}
