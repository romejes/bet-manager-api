<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @mixin IdeHelperBet
 */
class Bet extends Model
{
    use HasFactory;

    protected $fillable = [
        'sportsbook_id',
        'odds',
        'bet_type_id',
        'stake',
        'bet_status_id',
        'net_profit',
        'is_live',
        'comments',
    ];

    protected $casts = [
        'is_live' => 'boolean',
        "odds" => "numeric",
        "stake" => "numeric",
        "net_profit" => "numeric"
    ];

    //  ====== RELACIONES =======

    public function sportsbook()
    {
        return $this->belongsTo(SportsBook::class);
    }

    public function type()
    {
        return $this->belongsTo(BetType::class, 'bet_type_id');
    }

    public function status()
    {
        return $this->belongsTo(BetStatus::class, 'bet_status_id');
    }

    public function selections()
    {
        return $this->hasMany(BetSelection::class);
    }
}
