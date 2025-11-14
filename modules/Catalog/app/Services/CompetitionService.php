<?php
namespace BetManager\Catalog\Services;

use App\Exceptions\DomainRuleException;
use BetManager\Catalog\Models\Competition;
use BetManager\Catalog\Queries\CompetitionQuery;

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
        $this->ensureUniqueScopeAndName(
            $values["competition_scope_id"],
            $values["name"],
        );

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

        $this->ensureUniqueScopeAndName(
            $values["competition_scope_id"],
            $values["name"],
            $competition->id
        );

        $competition->fill($values)
            ->save();

        return $competition->refresh();
    }

    /**
     * Valida que la competicion no tenga un nombre y ambito existente
     * @param int $competitionScopeId
     * @param string $name
     * @param int|null $ignoreId
     * @throws \DomainException
     * @return void
     */
    private function ensureUniqueScopeAndName(int $competitionScopeId, string $name, ?int $ignoreId = null): void
    {
        $existingCompetition = $this->query
            ->findByScopeAndName($competitionScopeId, $name);

        if ($existingCompetition && $existingCompetition->id !== $ignoreId) {
            throw new DomainRuleException('Ya existe una competencia con el mismo ambito y nombre.');
        }
    }
}
