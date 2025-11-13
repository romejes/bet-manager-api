<?php
namespace BetManager\Catalog\Tests\Feature\Markets;

use BetManager\Catalog\Models\Market;
use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class DeleteMarketTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.markets.destroy";
    }

    public function test_returns_204_when_market_was_deleted(): void
    {
        $market = Market::factory()->create();

        $url = route($this->routeName, ["market_id" => $market->id]);
        $response = $this->deleteJson($url);

        $response->assertNoContent();

        $this->assertDatabaseMissing("markets", ["id" => $market->id]);
    }

    public function test_returns_404_when_market_was_not_found(): void
    {
        $marketId = 1;

        $url = route($this->routeName, ["market_id" => $marketId]);
        $response = $this->deleteJson($url);

        $response->assertNotFound();
    }
}
