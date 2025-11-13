<?php

use BetManager\Catalog\Http\Controllers\CompetitionController;
use BetManager\Catalog\Http\Controllers\MarketController;
use BetManager\Catalog\Http\Controllers\SportsBookController;
use Illuminate\Support\Facades\Route;

Route::prefix("v1")->group(function () {
    Route::apiResource("sportsbooks", SportsBookController::class)
        ->names("sportsbooks");

    Route::apiResource("competition_id", CompetitionController::class)
        ->names("competitions");

    Route::apiResource("market_id", MarketController::class)
        ->names("markets");
});
