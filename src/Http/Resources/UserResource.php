<?php

namespace Src\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource for transforming User model to JSON.
 */
class UserResource extends JsonResource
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
            'email' => $this->email,
            'phone' => $this->phone,

            'roles' => $this->whenLoaded('roles', function () {
                return $this->roles->map(function ($role) {
                    return [
                        'id' => $role->id,
                        'name' => $role->name,
                    ];
                });
            }),
            'createdAt' => $this->created_at?->format('Y-m-d H:i:s') ?? null,
            'updatedAt' => $this->updated_at?->format('Y-m-d H:i:s') ?? null,
            'deletedAt' => $this->deleted_at?->format('Y-m-d H:i:s') ?? null,
        ];
    }
}
