<?php
namespace BetManager\Catalog\Queries;

use BetManager\Catalog\Models\Market;

class MarketQuery
{
    public function __construct(private Market $model)
    {
    }

    /**
     * Obtiene todos los registros paginados
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function fetchAllAndPaginate(int $perPage = 10)
    {
        return $this->model
            ->query()
            ->paginate($perPage);
    }
}
