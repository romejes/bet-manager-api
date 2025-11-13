<?php

namespace BetManager\Catalog\Tests\Feature;

use BetManager\Catalog\Models\Competition;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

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

        $url = route($this->routeName, ["competition_id" => $competition->id]);
        $payload = ["name" => "Liga 1"];
        $response = $this->putJson($url, $payload);

        $response->assertOk()
            ->assertJson([
                "data" => [
                    "id" => $competition->id,
                    "name" => $payload["name"]
                ]
            ]);
    }

    public function test_returns_404_when_competition_was_not_found(): void
    {
        $competitionId = 1;

        $url = route($this->routeName, ["competition_id" => $competitionId]);
        $payload = ["name" => "Liga 1"];
        $response = $this->putJson($url, $payload);

        $response->assertNotFound();
    }

    public function test_returns_422_when_competition_name_is_required(): void
    {
        $competition = Competition::factory()->create();

        $url = route($this->routeName, ["competition_id" => $competition->id]);
        $payload = ["name" => ""];
        $response = $this->putJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }

    public function test_returns_422_when_competition_name_is_already_used(): void
    {
        $competition = Competition::factory()->create();

        $anotherCompetition = Competition::factory()->create();

        $url = route($this->routeName, ["competition_id" => $competition->id]);
        $payload = ["name" => $anotherCompetition->name];
        $response = $this->putJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }

    public function test_returns_200_when_competition_name_stills_same(): void
    {
        $competition = Competition::factory()->create();

        $url = route($this->routeName, ["competition_id" => $competition->id]);
        $payload = ["name" => $competition->name];
        $response = $this->putJson($url, $payload);

        $response->assertOk();
    }
}
