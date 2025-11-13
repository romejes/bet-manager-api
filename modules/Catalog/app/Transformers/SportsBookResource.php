<?php

namespace BetManager\Catalog\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SportsBookResource extends JsonResource
{
    /**
     * @var \BetManager\Catalog\Models\SportsBook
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
            "is_active" => $this->resource->is_active
        ];
    }
}
