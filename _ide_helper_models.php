<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace BetManager\Catalog\Models{
/**
 * @property int $id
 * @property string $name
 * @property int $competition_scope_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \BetManager\Catalog\Models\CompetitionScope $competitionScope
 * @method static \BetManager\Catalog\Database\Factories\CompetitionFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition whereCompetitionScopeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperCompetition {}
}

namespace BetManager\Catalog\Models{
/**
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \BetManager\Catalog\Database\Factories\CompetitionScopeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompetitionScope newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompetitionScope newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompetitionScope query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompetitionScope whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompetitionScope whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompetitionScope whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompetitionScope whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperCompetitionScope {}
}

namespace BetManager\Catalog\Models{
/**
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \BetManager\Catalog\Database\Factories\MarketFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Market newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Market newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Market query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Market whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Market whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Market whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Market whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperMarket {}
}

namespace BetManager\Catalog\Models{
/**
 * @property int $id
 * @property string $name
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \BetManager\Catalog\Database\Factories\SportsBookFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperSportsBook {}
}

