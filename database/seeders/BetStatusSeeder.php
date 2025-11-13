<?php

namespace Database\Seeders;

use App\Models\BetStatus;
use App\Enums\BetStatusEnum;
use Illuminate\Database\Seeder;

class BetStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (BetStatusEnum::cases() as $status) {
            BetStatus::firstOrCreate(['name' => $status->value]);
        }
    }
}
