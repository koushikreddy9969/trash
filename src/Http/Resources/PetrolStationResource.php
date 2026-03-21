<?php

namespace Src\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource for transforming PetrolStation model to JSON.
 */
class PetrolStationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,

            'name' => $this->name,
            'brand' => $this->brand,

            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'address' => $this->address,

            'fuelPrices' => $this->fuel_prices,

            'distance' => $this->when(isset($this->distance), round($this->distance, 2)),

            'createdAt' => $this->created_at?->format('Y-m-d H:i:s') ?? null,
            'updatedAt' => $this->updated_at?->format('Y-m-d H:i:s') ?? null,
            'deletedAt' => $this->deleted_at?->format('Y-m-d H:i:s') ?? null,
        ];
    }
}