<?php

namespace BetManager\Catalog\Tests\Feature\SportsBook;

use BetManager\Catalog\Models\SportsBook;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ToggleActiveSportsBookTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.sportsbooks.active";
    }

    public function test_returns_200_when_sportsbook_toggles_to_active_or_inactive(): void
    {
        $currentActiveStatus = $this->faker->boolean;

        $sportsBook = SportsBook::factory()
            ->create(["is_active" => $currentActiveStatus]);

        $url = route($this->routeName, ["sportsbook" => $sportsBook->id]);
        $response = $this->patchJson($url);

        $response->assertOk()
            ->assertJson([
                "data" => [
                    "id" => $sportsBook->id,
                    "is_active" => !$currentActiveStatus
                ]
            ]);
    }

    public function test_returns_404_when_sportsbook_was_not_found(): void
    {
        $sportsBookId = 1;

        $url = route($this->routeName, ["sportsbook" => $sportsBookId]);
        $response = $this->patchJson($url);

        $response->assertNotFound();
    }
}
