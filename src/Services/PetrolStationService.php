<?php

namespace Src\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Src\Contracts\Services\PetrolStationServiceInterface;
use Src\Http\Requests\PetrolStationRequest;
use Src\Models\PetrolStation;
use Src\Services\Concerns\HasPagination;

/**
 * Service responsible for handling business logic
 * related to Petrol Station entities.
 */
class PetrolStationService implements PetrolStationServiceInterface
{
    use HasPagination;

    /**
     * Create a new Petrol Station.
     */
    public function createFromRequest(PetrolStationRequest $request): PetrolStation
    {
        $station = new PetrolStation;

        $station->name = $request->name;
        $station->brand = $request->brand;
        $station->latitude = $request->latitude;
        $station->longitude = $request->longitude;
        $station->address = $request->address;
        $station->fuel_prices = $request->fuel_prices;

        $station->save();

        return $station;
    }

    /**
     * Update an existing Petrol Station.
     */
    public function updateFromRequest(int $id, PetrolStationRequest $request): PetrolStation
    {
        $station = PetrolStation::findOrFail($id);

        $station->name = $request->name;
        $station->brand = $request->brand;
        $station->latitude = $request->latitude;
        $station->longitude = $request->longitude;
        $station->address = $request->address;
        $station->fuel_prices = $request->fuel_prices;

        $station->save();

        return $station->fresh();
    }

    /**
     * Retrieve paginated Petrol Stations.
     */
    public function getStations(
        int $pageNumber = 1,
        int $pageSize = 10,
        ?bool $pagination = null
    ): LengthAwarePaginator {
        return $this->getPaginatedResults(
            PetrolStation::query(),
            $pageNumber,
            $pageSize,
            null,
            $pagination
        );
    }

    /**
     * Get nearby petrol stations using Haversine formula.
     */
    public function getNearbyStations(
        float $lat,
        float $lng,
        int $radius = 10
    ): Collection {
        $haversine = "
        6371 * acos(
            cos(radians(?)) *
            cos(radians(latitude)) *
            cos(radians(longitude) - radians(?)) +
            sin(radians(?)) *
            sin(radians(latitude))
        )
    ";

        return PetrolStation::selectRaw("*, ($haversine) AS distance", [$lat, $lng, $lat])
            ->whereRaw("($haversine) <= ?", [$lat, $lng, $lat, $radius])
            ->orderBy('distance')
            ->get();
    }
}
