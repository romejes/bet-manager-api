<?php
namespace BetManager\Catalog\Tests\Feature;

use BetManager\Catalog\Models\Competition;
use Tests\TestCase;
use Symfony\Component\HttpFoundation\Response;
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
        $url = route($this->routeName);
        $payload = ["name" => "Liga 1"];
        $response = $this->postJson($url, $payload);

        $response->assertCreated()
            ->assertJson([
                "data" => [
                    "name" => $payload["name"]
                ]
            ]);
    }

    public function test_returns_422_when_competition_name_is_required(): void
    {
        $url = route($this->routeName);
        $payload = ["name" => ""];
        $response = $this->postJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }

    public function test_returns_422_when_competition_name_is_already_used(): void
    {
        $existingCompetition = Competition::factory()->create();

        $url = route($this->routeName);
        $payload = ["name" => $existingCompetition->name];
        $response = $this->postJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }
}
