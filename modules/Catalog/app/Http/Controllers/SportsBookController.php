<?php

namespace BetManager\Catalog\Http\Controllers;

use App\Http\Controllers\Controller;
use BetManager\Catalog\Http\Requests\CreateSportsBookRequest;
use BetManager\Catalog\Http\Requests\UpdateSportsBookRequest;
use BetManager\Catalog\Services\SportsBookService;
use BetManager\Catalog\Transformers\SportsBookResource;

class SportsBookController extends Controller
{
    public function __construct(private SportsBookService $sportsBookService)
    {
    }

    /**
     * Listar casas de apuesta
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        $sportsBooks = $this->sportsBookService->getAll();
        return SportsBookResource::collection($sportsBooks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateSportsBookRequest $request)
    {
        $sportsBook = $this->sportsBookService->create($request->all());
        return new SportsBookResource($sportsBook);
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $sportsBook = $this->sportsBookService->find($id);
        return new SportsBookResource($sportsBook);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSportsBookRequest $request, $id)
    {
        $sportsBook = $this->sportsBookService->findAndUpdate($id, $request->all());
        return new SportsBookResource($sportsBook);
    }
}
