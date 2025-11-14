<?php

namespace BetManager\Catalog\Tests\Feature\Competition;

use Tests\TestCase;
use BetManager\Catalog\Models\Competition;
use Symfony\Component\HttpFoundation\Response;
use BetManager\Catalog\Models\CompetitionScope;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class UpdateCompetitionTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.competitions.update";
    }

    public function test_returns_200_when_competition_was_updated(): void
    {
        $competition = Competition::factory()->create();
        $anotherCompetitionScope = CompetitionScope::factory()->create();

        $url = route($this->routeName, ["competition_id" => $competition->id]);
        $payload = [
            "name" => "Liga 1",
            "competition_scope_id" => $anotherCompetitionScope->id
        ];
        $response = $this->putJson($url, $payload);

        $response->assertOk()
            ->assertJson([
                "data" => [
                    "id" => $competition->id,
                    "name" => $payload["name"],
                    "competition_scope" => [
                        "id" => $payload["competition_scope_id"]
                    ]
                ]
            ]);
    }

    public function test_returns_200_and_updated_competition_when_scope_and_name_are_not_modified(): void
    {
        $competition = Competition::factory()->create();

        $url = route($this->routeName, ["competition_id" => $competition->id]);
        $payload = [
            "name" => $competition->name,
            "competition_scope_id" => $competition->competition_scope_id
        ];
        $response = $this->putJson($url, $payload);

        $response->assertOk()
            ->assertJson([
                "data" => [
                    "id" => $competition->id,
                    "name" => $payload["name"],
                    "competition_scope" => [
                        "id" => $payload["competition_scope_id"]
                    ]
                ]
            ]);
    }

    public function test_returns_404_when_competition_was_not_found(): void
    {
        $competitionId = 1;
        $anotherCompetitionScope = CompetitionScope::factory()->create();

        $url = route($this->routeName, ["competition_id" => $competitionId]);
        $payload = [
            "name" => "Liga 1",
            "competition_scope_id" => $anotherCompetitionScope->id
        ];
        $response = $this->putJson($url, $payload);

        $response->assertNotFound();
    }

    public function test_returns_422_when_competition_name_is_required(): void
    {
        $competition = Competition::factory()->create();
        $competitionScope = CompetitionScope::factory()->create();

        $url = route($this->routeName, ["competition_id" => $competition->id]);
        $payload = [
            "name" => "",
            "competition_scope_id" => $competitionScope->id
        ];
        $response = $this->putJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }

    public function test_returns_422_when_competition_scope_id_is_required(): void
    {
        $competition = Competition::factory()->create();

        $url = route($this->routeName, ["competition_id" => $competition->id]);
        $payload = [
            "name" => "Liga 1",
            "competition_scope_id" => null
        ];
        $response = $this->putJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["competition_scope_id"]);
    }

    public function test_returns_422_when_competition_scope_and_name_are_taken(): void
    {
        $competition = Competition::factory()->create();
        $anotherCompetition = Competition::factory()->create();

        $url = route($this->routeName, ["competition_id" => $competition->id]);
        $payload = [
            "name" => $anotherCompetition->name,
            "competition_scope_id" => $anotherCompetition->competition_scope_id
        ];
        $response = $this->putJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJson([
                "message" => 'Ya existe una competencia con el mismo ambito y nombre.'
            ]);
    }
}
