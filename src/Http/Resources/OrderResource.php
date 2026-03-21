<?php

namespace Src\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource for transforming Order model to JSON.
 */
class OrderResource extends JsonResource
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

            'userId' => $this->user_id,
            'petrolStationId' => $this->petrol_station_id,

            'fuelType' => $this->fuel_type?->value ?? $this->fuel_type,

            'quantity' => $this->quantity,
            'pricePerLiter' => $this->price_per_liter,
            'totalPrice' => $this->total_price,

            'deliveryAddress' => $this->delivery_address,

            'lat' => $this->lat,
            'lng' => $this->lng,

            'status' => $this->status?->value ?? $this->status,

            'createdAt' => $this->created_at?->format('Y-m-d H:i:s') ?? null,
            'updatedAt' => $this->updated_at?->format('Y-m-d H:i:s') ?? null,
            'deletedAt' => $this->deleted_at?->format('Y-m-d H:i:s') ?? null,
        ];
    }
}