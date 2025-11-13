<?php

namespace BetManager\Catalog\Models;

use BetManager\Catalog\Database\Factories\MarketFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @mixin IdeHelperMarket
 */
class Market extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    protected static function newFactory()
    {
        return MarketFactory::new();
    }
}
