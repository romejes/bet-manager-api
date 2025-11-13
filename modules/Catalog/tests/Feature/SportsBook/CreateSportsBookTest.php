<?php
namespace BetManager\Catalog\Tests\Feature\SportsBook;

use Tests\TestCase;
use BetManager\Catalog\Models\SportsBook;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class CreateSportsBookTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.sportsbooks.store";
    }

    public function test_returns_201_when_sportsbook_was_created(): void
    {
        $url = route($this->routeName);
        $payload = ["name" => "Coolbet"];
        $response = $this->postJson($url, $payload);

        $response->assertCreated()
            ->assertJson([
                "data" => [
                    "name" => $payload["name"],
                    "is_active" => true
                ]
            ]);
    }

    public function test_returns_422_when_sportsbook_name_is_required(): void
    {
        $url = route($this->routeName);
        $payload = ["name" => ""];
        $response = $this->postJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }

    public function test_returns_422_when_sportsbook_name_is_already_used(): void
    {
        $existingSportsBook = SportsBook::factory()->create();

        $url = route($this->routeName);
        $payload = ["name" => $existingSportsBook->name];
        $response = $this->postJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }
}
