<?php
namespace BetManager\Catalog\Tests\Feature\Competition;

use Tests\TestCase;
use BetManager\Catalog\Models\Competition;
use Symfony\Component\HttpFoundation\Response;
use BetManager\Catalog\Models\CompetitionScope;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class CreateCompetitionTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.competitions.store";
    }

    public function test_returns_201_when_competition_was_created(): void
    {
        $competitionScope = CompetitionScope::factory()->create();

        $url = route($this->routeName);
        $payload = [
            "name" => "Liga 1",
            "competition_scope_id" => $competitionScope->id
        ];
        $response = $this->postJson($url, $payload);

        $response->assertCreated()
            ->assertJson([
                "data" => [
                    "name" => $payload["name"],
                    "competition_scope" => [
                        "id" => $competitionScope->id
                    ]
                ]
            ]);
    }

    public function test_returns_422_when_competition_name_is_required(): void
    {
        $competitionScope = CompetitionScope::factory()->create();

        $url = route($this->routeName);
        $payload = [
            "name" => "",
            "competitions_scope_id" => $competitionScope->id
        ];
        $response = $this->postJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }

    public function test_returns_422_when_competition_scope_id_is_required(): void
    {
        $url = route($this->routeName);
        $payload = [
            "name" => "Liga 1",
            "competition_scope_id" => null
        ];
        $response = $this->postJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["competition_scope_id"]);
    }

    public function test_returns_422_when_competition_scope_id_and_name_are_taken(): void
    {
        $competition = Competition::factory()->create();

        $url = route($this->routeName);
        $payload = [
            "name" => $competition->name,
            "competition_scope_id" => $competition->competition_scope_id
        ];
        $response = $this->postJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJson([
                "message" => 'Ya existe una competencia con el mismo ambito y nombre.'
            ]);
    }
}
