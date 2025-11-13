<?php

namespace BetManager\Catalog\Tests\Feature\SportsBook;

use BetManager\Catalog\Models\SportsBook;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ListSportsBooksTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.sportsbooks.index";
    }

    public function test_returns_200_and_sportsbooks_with_pagination(): void
    {
        SportsBook::factory()->count(5)->create();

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
