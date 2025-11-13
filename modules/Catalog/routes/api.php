<?php

use BetManager\Catalog\Http\Controllers\SportsBookController;
use Illuminate\Support\Facades\Route;

Route::prefix("v1")->group(function () {
    Route::apiResource("sportsbooks", SportsBookController::class)->names("sportsbooks");
});
