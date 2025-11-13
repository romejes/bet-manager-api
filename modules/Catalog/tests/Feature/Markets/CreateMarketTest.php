<?php
namespace BetManager\Catalog\Tests\Feature\Markets;

use BetManager\Catalog\Models\Market;
use Tests\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class CreateMarketTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.markets.store";
    }

    public function test_returns_201_when_market_was_created(): void
    {
        $url = route($this->routeName);
        $payload = ["name" => "Doble oportunidad"];
        $response = $this->postJson($url, $payload);

        $response->assertCreated()
            ->assertJson([
                "data" => [
                    "name" => $payload["name"]
                ]
            ]);
    }

    public function test_returns_422_when_market_name_is_required(): void
    {
        $url = route($this->routeName);
        $payload = ["name" => ""];
        $response = $this->postJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }

    public function test_returns_422_when_market_name_is_already_used(): void
    {
        $existingMarket = Market::factory()->create();

        $url = route($this->routeName);
        $payload = ["name" => $existingMarket->name];
        $response = $this->postJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }
}
