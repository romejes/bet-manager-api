<?php

namespace BetManager\Catalog\Tests\Feature\Markets;

use BetManager\Catalog\Models\Market;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FindMarketTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.markets.show";
    }

    public function test_returns_200_when_market_was_found(): void
    {
        $market = Market::factory()->create();

        $url = route($this->routeName, ["market_id" => $market->id]);
        $response = $this->getJson($url);

        $response->assertOk()
            ->assertJson([
                "data" => [
                    "id" => $market->id,
                    "name" => $market->name
                ]
            ]);
    }

    public function test_returns_404_when_market_was_not_found(): void
    {
        $marketId = 1;

        $url = route($this->routeName, ["market_id" => $marketId]);
        $response = $this->getJson($url);

        $response->assertNotFound();
    }
}
