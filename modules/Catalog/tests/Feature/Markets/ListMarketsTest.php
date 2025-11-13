<?php

namespace BetManager\Catalog\Tests\Feature\Markets;

use BetManager\Catalog\Models\Market;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ListMarketsTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.markets.index";
    }

    public function test_returns_200_and_markets_with_pagination(): void
    {
        Market::factory()->count(5)->create();

        $url = route($this->routeName);
        $response = $this->getJson($url);

        $response->assertOk()
            ->assertJsonCount(5, "data")
            ->assertJsonStructure([
                "data",
                "meta"
            ]);
    }
}
