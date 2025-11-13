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

    public function index()
    {
        $sportsBooks = $this->sportsBookService->getAll();
        return SportsBookResource::collection($sportsBooks);
    }

    public function store(CreateSportsBookRequest $request)
    {
        $sportsBook = $this->sportsBookService->create($request->all());
        return new SportsBookResource($sportsBook);
    }

    public function show($id)
    {
        $sportsBook = $this->sportsBookService->find($id);
        return new SportsBookResource($sportsBook);
    }

    public function update(UpdateSportsBookRequest $request, $id)
    {
        $sportsBook = $this->sportsBookService->edit($id, $request->all());
        return new SportsBookResource($sportsBook);
    }

    public function destroy(int $id)
    {
        $this->sportsBookService->delete($id);
        return response()->noContent();
    }

    public function activate(int $sportsBookId)
    {
        $sportsBook = $this->sportsBookService->toggleActive($sportsBookId);
        return new SportsBookResource($sportsBook);
    }
}
