<?php

namespace BetManager\Catalog\Models;

use BetManager\Catalog\Database\Factories\SportsBookFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperSportsBook
 */
class SportsBook extends Model
{
    use HasFactory;

    protected $table = "sportsbooks";

    protected $fillable = [
        "name",
        "is_active"
    ];

    protected $attributes = [
        "is_active" => true
    ];

    protected $casts = [
        "is_active" => "boolean"
    ];

    protected static function newFactory()
    {
        return SportsBookFactory::new();
    }
}
