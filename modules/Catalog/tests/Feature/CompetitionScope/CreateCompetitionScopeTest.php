<?php
namespace BetManager\Catalog\Tests\Feature\CompetitionScope;

use BetManager\Catalog\Models\CompetitionScope;
use Tests\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class CreateCompetitionScopeTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.competition-scopes.store";
    }

    public function test_returns_201_when_competition_scope_was_created(): void
    {
        $url = route($this->routeName);
        $payload = ["name" => "Perú"];
        $response = $this->postJson($url, $payload);

        $response->assertCreated()
            ->assertJson([
                "data" => [
                    "name" => $payload["name"]
                ]
            ]);
    }

    public function test_returns_422_when_competition_scope_name_is_required(): void
    {
        $url = route($this->routeName);
        $payload = ["name" => ""];
        $response = $this->postJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }

    public function test_returns_422_when_competition_acope_name_is_already_used(): void
    {
        $existingCompetitionScope = CompetitionScope::factory()->create();

        $url = route($this->routeName);
        $payload = ["name" => $existingCompetitionScope->name];
        $response = $this->postJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }
}
