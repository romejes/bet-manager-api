<?php

namespace BetManager\Catalog\Tests\Feature\SportsBook;

use BetManager\Catalog\Models\SportsBook;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class UpdateSportsBooksTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.sportsbooks.update";
    }

    public function test_returns_200_when_sportsbook_was_updated(): void
    {
        $sportsBook = SportsBook::factory()->create();

        $url = route($this->routeName, ["sportsbook" => $sportsBook->id]);
        $payload = ["name" => "Coolbet"];
        $response = $this->putJson($url, $payload);

        $response->assertOk()
            ->assertJson([
                "data" => [
                    "id" => $sportsBook->id,
                    "name" => $payload["name"],
                    "is_active" => $sportsBook->is_active
                ]
            ]);
    }

    public function test_returns_404_when_sportsbook_was_not_found(): void
    {
        $sportsBookId = 1;

        $url = route($this->routeName, ["sportsbook" => $sportsBookId]);
        $payload = ["name" => "Coolbet"];
        $response = $this->putJson($url, $payload);

        $response->assertNotFound();
    }

    public function test_returns_422_when_sportsbook_name_is_required(): void
    {
        $sportsBook = SportsBook::factory()->create();

        $url = route($this->routeName, ["sportsbook" => $sportsBook->id]);
        $payload = ["name" => ""];
        $response = $this->putJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }

    public function test_returns_422_when_sportsbook_name_is_already_used(): void
    {
        $sportsBook = SportsBook::factory()->create();

        $anotherSportsBook = SportsBook::factory()->create();

        $url = route($this->routeName, ["sportsbook" => $sportsBook->id]);
        $payload = ["name" => $anotherSportsBook->name];
        $response = $this->putJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }

    public function test_returns_200_when_sportsbook_name_stills_same(): void
    {
        $sportsBook = SportsBook::factory()->create();

        $url = route($this->routeName, ["sportsbook" => $sportsBook->id]);
        $payload = ["name" => $sportsBook->name];
        $response = $this->putJson($url, $payload);

        $response->assertOk()
            ->assertJson([
                "data" => [
                    "id" => $sportsBook->id,
                    "name" => $payload["name"],
                    "is_active" => $sportsBook->is_active
                ]
            ]);
    }
}
