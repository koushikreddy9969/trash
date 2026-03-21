<?php

namespace Src\Contracts\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Http\Requests\PetrolStationRequest;
use Src\Models\PetrolStation;

/**
 * Interface for handling Petrol Station service operations.
 */
interface PetrolStationServiceInterface
{
    /**
     * Create a new Petrol Station from request data.
     *
     * @param PetrolStationRequest $request
     * @return PetrolStation
     */
    public function createFromRequest(
        PetrolStationRequest $request
    ): PetrolStation;

    /**
     * Update an existing Petrol Station.
     *
     * @param int $id
     * @param PetrolStationRequest $request
     * @return PetrolStation
     */
    public function updateFromRequest(
        int $id,
        PetrolStationRequest $request
    ): PetrolStation;

    /**
     * Retrieve paginated Petrol Stations.
     *
     * @param int       $pageNumber
     * @param int       $pageSize
     * @param bool|null $pagination
     *
     * @return LengthAwarePaginator
     */
    public function getStations(
        int $pageNumber = 1,
        int $pageSize = 10,
        ?bool $pagination = null
    ): LengthAwarePaginator;

    /**
     * Get nearby petrol stations based on latitude & longitude.
     *
     * @param float $lat
     * @param float $lng
     * @param int   $radius
     *
     * @return \Illuminate\Support\Collection
     */
    public function getNearbyStations(
        float $lat,
        float $lng,
        int $radius = 10
    );
}