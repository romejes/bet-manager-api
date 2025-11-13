<?php

namespace BetManager\Catalog\Http\Controllers;

use BetManager\Catalog\Http\Requests\UpdateCompetitionScopeRequest;
use App\Http\Controllers\Controller;
use BetManager\Catalog\Services\CompetitionScopeService;
use BetManager\Catalog\Transformers\CompetitionScopeResource;
use BetManager\Catalog\Http\Requests\CreateCompetitionScopeRequest;

class CompetitionScopeController extends Controller
{
    public function __construct(private CompetitionScopeService $competitionScopeService)
    {
    }

    public function index()
    {
        $competitionScopes = $this->competitionScopeService->getAll();
        return CompetitionScopeResource::collection($competitionScopes);
    }

    public function store(CreateCompetitionScopeRequest $request)
    {
        $competitionScope = $this->competitionScopeService->create($request->all());
        return new CompetitionScopeResource($competitionScope);
    }

    public function show($id)
    {
        $competitionScope = $this->competitionScopeService->find($id);
        return new CompetitionScopeResource($competitionScope);
    }

    public function update(UpdateCompetitionScopeRequest $request, $id)
    {
        $competitionScope = $this->competitionScopeService->findAndUpdate($id, $request->all());
        return new CompetitionScopeResource($competitionScope);
    }
}
