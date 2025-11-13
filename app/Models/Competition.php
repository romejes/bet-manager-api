<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperCompetition
 */
class Competition extends Model
{
    protected $fillable = ['name'];
}
