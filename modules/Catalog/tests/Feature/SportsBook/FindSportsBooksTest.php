<?php

namespace BetManager\Catalog\Tests\Feature\SportsBook;

use BetManager\Catalog\Models\SportsBook;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FindSportsBooksTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.sportsbooks.show";
    }

    public function test_returns_200_when_sportsbook_was_found(): void
    {
        $sportsBook = SportsBook::factory()->create();

        $url = route($this->routeName, ["sportsbook" => $sportsBook->id]);
        $response = $this->getJson($url);

        $response->assertOk()
            ->assertJson([
                "data" => [
                    "id" => $sportsBook->id,
                    "name" => $sportsBook->name,
                    "is_active" => $sportsBook->is_active
                ]
            ]);
    }

    public function test_returns_404_when_sportsbook_was_not_found(): void
    {
        $sportsBookId = 1;

        $url = route($this->routeName, ["sportsbook" => $sportsBookId]);
        $response = $this->getJson($url);

        $response->assertNotFound();
    }
}
