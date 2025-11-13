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


namespace App\Models{
/**
 * @property int $id
 * @property int $sportsbook_id
 * @property mixed $odds
 * @property int $bet_type_id
 * @property mixed $stake
 * @property int $bet_status_id
 * @property mixed $net_profit
 * @property bool $is_live
 * @property string|null $comments
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\BetSelection> $selections
 * @property-read int|null $selections_count
 * @property-read \App\Models\SportsBook $sportsbook
 * @property-read \App\Models\BetStatus $status
 * @property-read \App\Models\BetType $type
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bet newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bet newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bet query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bet whereBetStatusId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bet whereBetTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bet whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bet whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bet whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bet whereIsLive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bet whereNetProfit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bet whereOdds($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bet whereSportsbookId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bet whereStake($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bet whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperBet {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $bet_selection_id
 * @property int $market_id
 * @property string $pick
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Market $market
 * @property-read \App\Models\BetSelection|null $selection
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetBuilderSelection newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetBuilderSelection newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetBuilderSelection query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetBuilderSelection whereBetSelectionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetBuilderSelection whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetBuilderSelection whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetBuilderSelection whereMarketId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetBuilderSelection wherePick($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetBuilderSelection whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperBetBuilderSelection {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $bet_id
 * @property string $event_date
 * @property string $event
 * @property int $competition_id
 * @property string $pick
 * @property string $analysis
 * @property string $odds
 * @property int $bet_status_id
 * @property int $market_id
 * @property int $bet_type_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Bet|null $bet
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\BetBuilderSelection> $builderSelections
 * @property-read int|null $builder_selections_count
 * @property-read \App\Models\Competition $competition
 * @property-read \App\Models\Market $market
 * @property-read \App\Models\BetStatus $status
 * @property-read \App\Models\BetType $type
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection whereAnalysis($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection whereBetId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection whereBetStatusId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection whereBetTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection whereCompetitionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection whereEvent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection whereEventDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection whereMarketId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection whereOdds($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection wherePick($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetSelection whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperBetSelection {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \App\Enums\BetStatusEnum $name
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetStatus newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetStatus newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetStatus query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetStatus whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetStatus whereName($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperBetStatus {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BetType whereName($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperBetType {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Competition whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperCompetition {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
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

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SportsBook whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperSportsBook {}
}

