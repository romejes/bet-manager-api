<?php
namespace BetManager\Catalog\Queries;

use BetManager\Catalog\Models\SportsBook;

class SportsBookQuery
{
    public function __construct(private SportsBook $sportsBook)
    {
    }

    /**
     * Obtiene todos los registros paginados
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function fetchAllAndPaginate(int $perPage = 10)
    {
        return $this->sportsBook
            ->query()
            ->paginate($perPage);
    }
}
