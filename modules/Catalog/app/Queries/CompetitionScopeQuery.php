<?php
namespace BetManager\Catalog\Queries;

use BetManager\Catalog\Models\CompetitionScope;

class CompetitionScopeQuery
{
    public function __construct(private CompetitionScope $competitionScope)
    {
    }

    /**
     * Obtiene todos los registros paginados
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function fetchAllAndPaginate(int $perPage = 10)
    {
        return $this->competitionScope
            ->query()
            ->paginate($perPage);
    }
}
