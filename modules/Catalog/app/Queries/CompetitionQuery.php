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

    /**
     * Buscar una competencia que tenga un ambito y nombre
     * @param int $competitionScopeId
     * @param string $name
     * @return Competition|null
     */
    public function findByScopeAndName(int $competitionScopeId, string $name)
    {
        return $this->competition
            ->query()
            ->where([
                "competition_scope_id" => $competitionScopeId,
                "name" => $name
            ])
            ->first();
    }
}
