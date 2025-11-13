<?php

namespace App\Models;

use App\Enums\BetStatusEnum;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperBetStatus
 */
class BetStatus extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];

    protected $casts = [
        'name' => BetStatusEnum::class,
    ];
}
