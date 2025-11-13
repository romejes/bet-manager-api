<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperSportsBook
 */
class SportsBook extends Model
{
    protected $table = "sportsbooks";

    protected $fillable = [
        "name"
    ];
}
