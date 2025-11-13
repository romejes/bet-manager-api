<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperBetType
 */
class BetType extends Model
{
    protected $fillable = [
        "name"
    ];

    public $timestamps = false;
}
