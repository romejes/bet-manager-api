<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @mixin IdeHelperBetBuilderSelection
 */
class BetBuilderSelection extends Model
{
    use HasFactory;

    protected $fillable = [
        'bet_selection_id',
        'market_id',
        'pick',
    ];

    public function selection()
    {
        return $this->belongsTo(BetSelection::class);
    }

    public function market()
    {
        return $this->belongsTo(Market::class);
    }
}
