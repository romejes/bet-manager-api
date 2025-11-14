<?php

namespace BetManager\Catalog\Tests\Feature\Competition;

use BetManager\Catalog\Models\Competition;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FindCompetitionTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.competitions.show";
    }

    public function test_returns_200_when_competition_was_found(): void
    {
        $competition = Competition::factory()->create();

        $url = route($this->routeName, ["competition_id" => $competition->id]);
        $response = $this->getJson($url);

        $response->assertOk()
            ->assertJson([
                "data" => [
                    "id" => $competition->id,
                    "name" => $competition->name,
                    "competition_scope" => [
                        "id" => $competition->competition_scope_id
                    ]
                ]
            ]);
    }

    public function test_returns_404_when_competition_was_not_found(): void
    {
        $competitionId = 1;

        $url = route($this->routeName, ["competition_id" => $competitionId]);
        $response = $this->getJson($url);

        $response->assertNotFound();
    }
}
