<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @mixin IdeHelperBetSelection
 */
class BetSelection extends Model
{
    use HasFactory;

    protected $fillable = [
        'bet_id',
        "event",
        'event_date',
        'competition_id',
        'pick',
        'analysis',
        'odds',
        'bet_status_id',
        'market_id',
        'bet_type_id',
    ];

    //  ====== RELACIONES =======

    public function bet()
    {
        return $this->belongsTo(Bet::class);
    }

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function market()
    {
        return $this->belongsTo(Market::class);
    }

    public function type()
    {
        return $this->belongsTo(BetType::class, 'bet_type_id');
    }

    public function status()
    {
        return $this->belongsTo(BetStatus::class, 'bet_status_id');
    }

    public function builderSelections()
    {
        return $this->hasMany(BetBuilderSelection::class);
    }
}
