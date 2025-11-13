<?php

namespace BetManager\Catalog\Http\Controllers;

use App\Http\Controllers\Controller;
use BetManager\Catalog\Http\Requests\CreateCompetitionRequest;
use BetManager\Catalog\Http\Requests\UpdateCompetitionRequest;
use BetManager\Catalog\Services\CompetitionService;
use BetManager\Catalog\Transformers\CompetitionResource;

class CompetitionController extends Controller
{
    public function __construct(private CompetitionService $competitionService)
    {
    }

    public function index()
    {
        $competitions = $this->competitionService->getAll();
        return CompetitionResource::collection($competitions);
    }

    public function store(CreateCompetitionRequest $request)
    {
        $competition = $this->competitionService->create($request->all());
        return new CompetitionResource($competition);
    }

    public function show($id)
    {
        $competition = $this->competitionService->find($id);
        return new CompetitionResource($competition);
    }

    public function update(UpdateCompetitionRequest $request, $id)
    {
        $competition = $this->competitionService->findAndUpdate($id, $request->all());
        return new CompetitionResource($competition);
    }
}
