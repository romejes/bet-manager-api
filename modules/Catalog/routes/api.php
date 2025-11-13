<?php

use BetManager\Catalog\Http\Controllers\CompetitionController;
use BetManager\Catalog\Http\Controllers\CompetitionScopeController;
use BetManager\Catalog\Http\Controllers\MarketController;
use BetManager\Catalog\Http\Controllers\SportsBookController;
use Illuminate\Support\Facades\Route;

Route::prefix("v1")->group(function () {
    //  SportsBooks
    Route::apiResource("sportsbooks", SportsBookController::class)
        ->names("sportsbooks");

    Route::patch("sportsbooks/{sportsbook}/active", [SportsBookController::class, "activate"])
        ->name("sportsbooks.active");

    //  Competitions
    Route::apiResource("competition_scope_id", CompetitionScopeController::class)
        ->names("competition-scopes")
        ->only(["index", "show", "store", "update"]);

    Route::apiResource("competition_id", CompetitionController::class)
        ->names("competitions");

    Route::apiResource("market_id", MarketController::class)
        ->names("markets");
});
