<?php

namespace BetManager\Catalog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use BetManager\Catalog\Database\Factories\CompetitionScopeFactory;

class CompetitionScope extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        "name"
    ];

    protected static function newFactory(): CompetitionScopeFactory
    {
        return CompetitionScopeFactory::new();
    }
}
