<?php
namespace BetManager\Catalog\Queries;

use BetManager\Catalog\Models\Competition;

class CompetitionQuery
{
    public function __construct(private Competition $competition)
    {
    }

    /**
     * Obtiene todos los registros paginados
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function fetchAllAndPaginate(int $perPage = 10)
    {
        return $this->competition
            ->query()
            ->paginate($perPage);
    }
}
