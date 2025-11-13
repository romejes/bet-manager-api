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

    /**
     * Listar competencias
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        $competitions = $this->competitionService->getAll();
        return CompetitionResource::collection($competitions);
    }

    /**
     * Registra una competencia
     * @param \BetManager\Catalog\Http\Requests\CreateCompetitionRequest $request
     * @return CompetitionResource
     */
    public function store(CreateCompetitionRequest $request)
    {
        $competition = $this->competitionService->create($request->all());
        return new CompetitionResource($competition);
    }

    /**
     * Muestra una competencia
     * @param integer $id
     * @return CompetitionResource
     */
    public function show($id)
    {
        $competition = $this->competitionService->find($id);
        return new CompetitionResource($competition);
    }

    /**
     * Edita un competencia
     * @param \BetManager\Catalog\Http\Requests\UpdateCompetitionRequest $request
     * @param mixed $id
     * @return CompetitionResource
     */
    public function update(UpdateCompetitionRequest $request, $id)
    {
        $competition = $this->competitionService->findAndUpdate($id, $request->all());
        return new CompetitionResource($competition);
    }
}
