<?php

namespace BetManager\Catalog\Http\Controllers;

use App\Http\Controllers\Controller;
use BetManager\Catalog\Http\Requests\CreateMarketRequest;
use BetManager\Catalog\Http\Requests\UpdateMarketRequest;
use BetManager\Catalog\Services\MarketService;
use BetManager\Catalog\Transformers\MarketResource;

class MarketController extends Controller
{
    public function __construct(private MarketService $marketService)
    {
    }

    /**
     * Listar casas de apuesta
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        $sportsBooks = $this->marketService->getAll();
        return MarketResource::collection($sportsBooks);
    }

    /**
     * Registrar nuevo mercado
     * @param \BetManager\Catalog\Http\Requests\CreateMarketRequest $request
     * @return MarketResource
     */
    public function store(CreateMarketRequest $request)
    {
        $market = $this->marketService->create($request->all());
        return new MarketResource($market);
    }

    /**
     * Mostrar un mercado
     * @param integer $id
     * @return MarketResource
     */
    public function show($id)
    {
        $market = $this->marketService->find(marketId: $id);
        return new MarketResource($market);
    }

    /**
     * Modifica un mercado
     * @param \BetManager\Catalog\Http\Requests\UpdateMarketRequest $request
     * @param integer $id
     * @return MarketResource
     */
    public function update(UpdateMarketRequest $request, $id)
    {
        $market = $this->marketService->findAndUpdate($id, $request->all());
        return new MarketResource($market);
    }

    public function destroy(int $marketId)
    {
        $this->marketService->delete($marketId);
        return response()->noContent();
    }
}
