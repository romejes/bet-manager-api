<?php

namespace BetManager\Catalog\Tests\Feature\Markets;

use BetManager\Catalog\Models\Market;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class UpdateMarketTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.markets.update";
    }

    public function test_returns_200_when_market_was_updated(): void
    {
        $market = Market::factory()->create();

        $url = route($this->routeName, ["market_id" => $market->id]);
        $payload = ["name" => "Liga 1"];
        $response = $this->putJson($url, $payload);

        $response->assertOk()
            ->assertJson([
                "data" => [
                    "id" => $market->id,
                    "name" => $payload["name"]
                ]
            ]);
    }

    public function test_returns_404_when_market_was_not_found(): void
    {
        $marketId = 1;

        $url = route($this->routeName, ["market_id" => $marketId]);
        $payload = ["name" => "Liga 1"];
        $response = $this->putJson($url, $payload);

        $response->assertNotFound();
    }

    public function test_returns_422_when_market_name_is_required(): void
    {
        $market = Market::factory()->create();

        $url = route($this->routeName, ["market_id" => $market->id]);
        $payload = ["name" => ""];
        $response = $this->putJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }

    public function test_returns_422_when_market_name_is_already_used(): void
    {
        $market = Market::factory()->create();

        $anotherMarket = Market::factory()->create();

        $url = route($this->routeName, ["market_id" => $market->id]);
        $payload = ["name" => $anotherMarket->name];
        $response = $this->putJson($url, $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(["name"]);
    }

    public function test_returns_200_when_market_name_stills_same(): void
    {
        $market = Market::factory()->create();

        $url = route($this->routeName, ["market_id" => $market->id]);
        $payload = ["name" => $market->name];
        $response = $this->putJson($url, $payload);

        $response->assertOk();
    }
}
