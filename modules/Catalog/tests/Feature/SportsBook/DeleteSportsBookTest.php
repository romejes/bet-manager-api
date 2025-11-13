<?php
namespace BetManager\Catalog\Tests\Feature\SportsBook;

use Tests\TestCase;
use BetManager\Catalog\Models\SportsBook;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class DeleteSportsBookTest extends TestCase
{
    use DatabaseTransactions;

    private string $routeName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routeName = "api.sportsbooks.destroy";
    }

    public function test_returns_204_when_sportsbook_was_deleted(): void
    {
        $sportsBook = SportsBook::factory()->create();

        $url = route($this->routeName, ["sportsbook" => $sportsBook->id]);
        $response = $this->deleteJson($url);

        $response->assertNoContent();
    }

    public function test_returns_404_when_sportsbook_was_not_found(): void
    {
        $sportsBookId = 1;

        $url = route($this->routeName, ["sportsbook" => $sportsBookId]);
        $response = $this->deleteJson($url);

        $response->assertNotFound();
    }
}
