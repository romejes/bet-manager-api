<?php
namespace BetManager\Catalog\Services;

use BetManager\Catalog\Models\CompetitionScope;
use BetManager\Catalog\Queries\CompetitionScopeQuery;

class CompetitionScopeService
{
    public function __construct(private CompetitionScope $competitionScope, private CompetitionScopeQuery $query)
    {
    }

    /**
     * Obtiene todos los ambitos de competencia
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getAll()
    {
        return $this->query->fetchAllAndPaginate();
    }

    /**
     * Registra una nuevo ambito de competencia
     * @param array $values
     * @return \BetManager\Catalog\Models\CompetitionScope
     */
    public function create(array $values): CompetitionScope
    {
        return $this->competitionScope->create($values);
    }

    /**
     * Busca un ambito de competencia por el ID
     * @param int $competitionScopeId
     * @return \BetManager\Catalog\Models\CompetitionScope
     */
    public function find(int $competitionScopeId): CompetitionScope
    {
        return $this->competitionScope->findOrFail($competitionScopeId);
    }

    /**
     * Busca un ambito de competencia y la modifica
     * @param int $competitionScopeId
     * @param array $values
     * @return \BetManager\Catalog\Models\CompetitionScope
     */
    public function findAndUpdate(int $competitionScopeId, array $values): CompetitionScope
    {
        $competitionScope = $this->find($competitionScopeId);
        $competitionScope->fill($values)
            ->save();

        return $competitionScope->refresh();
    }
}
