<?php

namespace Src\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource for transforming RiderAssignment model to JSON.
 */
class RiderAssignmentResource extends JsonResource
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

            'orderId' => $this->order_id,
            'riderId' => $this->rider_id,

            'riderLat' => $this->rider_lat,
            'riderLng' => $this->rider_lng,

            'distanceKm' => $this->distance_km,

            'status' => $this->status?->value ?? $this->status,

            'assignedAt' => $this->assigned_at?->format('Y-m-d H:i:s') ?? null,
            'acceptedAt' => $this->accepted_at?->format('Y-m-d H:i:s') ?? null,
            'rejectedAt' => $this->rejected_at?->format('Y-m-d H:i:s') ?? null,

            'createdAt' => $this->created_at?->format('Y-m-d H:i:s') ?? null,
            'updatedAt' => $this->updated_at?->format('Y-m-d H:i:s') ?? null,
        ];
    }
}