<?php

namespace BetManager\Catalog\Tests\Feature\CompetitionScope;

use BetManager\Catalog\Models\Competition;
use BetManager\Catalog\Models\CompetitionScope;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class UpdateCompetitionScopeTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.competition-scopes.update";
    }

    public function test_returns_200_when_competition_scope_was_updated(): void
    {
        $competitionScope = CompetitionScope::factory()->create();

        $url = route($this->routeName, ["competition_scope_id" => $competitionScope->id]);
        $payload = ["name" => "Liga 1"];
        $response = $this->putJson($url, $payload);

        $response->assertOk()
            ->assertJson([
                "data" => [
                    "id" => $competitionScope->id,
                    "name" => $payload["name"]
                ]
            ]);
    }

    public function test_returns_404_when_competition_scope_was_not_found(): void
    {
        $competitionScopeId = 1;

        $url = route($this->routeName, ["competition_scope_id" => $competitionScopeId]);
        $payload = ["name" => "Liga 1"];
        $response = $this->putJson($url, $payload);

        $response->assertNotFound();
    }

    public function test_returns_422_when_competition_scope_name_is_required(): void
    {
        $competitionScope = CompetitionScope::factory()->create();

        $url = route($this->routeName, ["competition_scope_id" => $competitionScope->id]);
        $payload = ["name" => ""];
        $response = $this->putJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }

    public function test_returns_422_when_competition_scope_name_is_already_used(): void
    {
        $competitionScope = CompetitionScope::factory()->create();

        $anotherCompetitionScope = CompetitionScope::factory()->create();

        $url = route($this->routeName, ["competition_scope_id" => $competitionScope->id]);
        $payload = ["name" => $anotherCompetitionScope->name];
        $response = $this->putJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }

    public function test_returns_200_when_competition_scope_name_stills_same(): void
    {
        $competitionScope = CompetitionScope::factory()->create();

        $url = route($this->routeName, ["competition_scope_id" => $competitionScope->id]);
        $payload = ["name" => $competitionScope->name];
        $response = $this->putJson($url, $payload);

        $response->assertOk();
    }
}
