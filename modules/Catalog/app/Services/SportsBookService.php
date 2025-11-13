<?php
namespace BetManager\Catalog\Services;

use BetManager\Catalog\Models\SportsBook;
use BetManager\Catalog\Queries\SportsBookQuery;

class SportsBookService
{
    public function __construct(private SportsBook $sportsBook, private SportsBookQuery $query)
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
     * Registra una nueva casa
     * @param array $values
     * @return SportsBook
     */
    public function create(array $values): SportsBook
    {
        return $this->sportsBook->create($values);
    }

    /**
     * Busca una casa por el ID
     * @param int $sportsBookId
     * @return SportsBook
     */
    public function find(int $sportsBookId): SportsBook
    {
        return $this->sportsBook->findOrFail($sportsBookId);
    }

    /**
     * Busca una casa de apuesta y la modifica
     * @param int $sportsBookId
     * @param array $values
     * @return SportsBook
     */
    public function findAndUpdate(int $sportsBookId, array $values)
    {
        $sportsBook = $this->find($sportsBookId);
        $sportsBook->fill($values)
            ->save();

        return $sportsBook->refresh();
    }
}
