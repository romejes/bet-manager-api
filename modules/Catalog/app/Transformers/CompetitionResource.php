<?php

namespace BetManager\Catalog\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompetitionResource extends JsonResource
{
    /**
     * @var \BetManager\Catalog\Models\Competition
     */
    public $resource;

    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->resource->id,
            "name" => $this->resource->name,
            "competition_scope" => new CompetitionScopeResource($this->resource->competitionScope)
        ];
    }
}
