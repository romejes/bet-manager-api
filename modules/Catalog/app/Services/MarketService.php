<?php
namespace BetManager\Catalog\Services;

use BetManager\Catalog\Models\Market;
use BetManager\Catalog\Queries\MarketQuery;

class MarketService
{
    public function __construct(private Market $market, private MarketQuery $query)
    {
    }

    /**
     * Obtiene todas los mercados
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getAll()
    {
        return $this->query->fetchAllAndPaginate();
    }

    /**
     * Registra un nuevo mercado
     * @param array $values
     * @return \BetManager\Catalog\Models\Market
     */
    public function create(array $values): Market
    {
        return $this->market->create($values);
    }

    /**
     * Busca un mercado por el ID
     * @param int $marketId
     * @return \BetManager\Catalog\Models\Market
     */
    public function find(int $marketId): Market
    {
        return $this->market->findOrFail($marketId);
    }

    /**
     * Busca un mercado y la modifica
     * @param int $competitionId
     * @param array $values
     * @return \BetManager\Catalog\Models\Market
     */
    public function findAndUpdate(int $marketId, array $values): Market
    {
        $market = $this->find($marketId);
        $market->fill($values)
            ->save();

        return $market->refresh();
    }

    /**
     * Elimina un mercado
     * @param int $marketId
     * @return void
     */
    public function delete(int $marketId)
    {
        $market = $this->find($marketId);
        $market->delete();
    }
}
