<?php

namespace Src\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource for transforming Rider model to JSON.
 */
class RiderResource extends JsonResource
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

            'name' => $this->name,
            'vehicleName' => $this->vehicle_name,
            'vehicleNumber' => $this->vehicle_number,

            'licenseNumber' => $this->license_number,
            'licenseDocument' => $this->license_document,
            'rcDocument' => $this->rc_document,
            'insuranceDocument' => $this->insurance_document,

            'availabilityStatus' => $this->availability_status?->value ?? $this->availability_status,
            'riderStatus' => $this->rider_status?->value ?? $this->rider_status,

            'lat' => $this->lat,
            'lng' => $this->lng,

            'currentOrderId' => $this->current_order_id,

            'lastActiveAt' => $this->last_active_at?->format('Y-m-d H:i:s') ?? null,

            'createdAt' => $this->created_at?->format('Y-m-d H:i:s') ?? null,
            'updatedAt' => $this->updated_at?->format('Y-m-d H:i:s') ?? null,
            'deletedAt' => $this->deleted_at?->format('Y-m-d H:i:s') ?? null,
        ];
    }
}