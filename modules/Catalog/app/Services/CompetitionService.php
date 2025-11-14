<?php
namespace BetManager\Catalog\Services;

use BetManager\Catalog\Models\Competition;
use BetManager\Catalog\Queries\CompetitionQuery;
use Exception;

class CompetitionService
{
    public function __construct(private Competition $competition, private CompetitionQuery $query)
    {
    }

    /**
     * Obtiene todas las casas de apuesta
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getAll()
    {
        return $this->query->fetchAllAndPaginate();
    }

    /**
     * Registra una nueva competencia
     * @param array $values
     * @return \BetManager\Catalog\Models\Competition
     */
    public function create(array $values): Competition
    {
        return $this->competition->create($values);
    }

    /**
     * Busca una competencia por el ID
     * @param int $competitionId
     * @return \BetManager\Catalog\Models\Competition
     */
    public function find(int $competitionId): Competition
    {
        return $this->competition->findOrFail($competitionId);
    }

    /**
     * Busca una competencia y la modifica
     * @param int $competitionId
     * @param array $values
     * @return \BetManager\Catalog\Models\Competition
     */
    public function findAndUpdate(int $competitionId, array $values): Competition
    {
        $competition = $this->find($competitionId);

        $competition->fill($values)
            ->save();

        return $competition->refresh();
    }
}
