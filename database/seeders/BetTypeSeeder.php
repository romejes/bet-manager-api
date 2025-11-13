<?php

namespace Database\Seeders;

use App\Models\BetType;
use Illuminate\Database\Seeder;

class BetTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BetType::insertOrIgnore([
            ["name" => "Simple"],
            ["name" => "Combinada"],
            ["name" => "Bet-Builder"]
        ]);
    }
}
