<?php

namespace Src\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Src\Contracts\Services\PetrolStationServiceInterface;
use Src\Http\Requests\PetrolStationRequest;
use Src\Http\Requests\PaginatedIndexRequest;
use Src\Http\Resources\PetrolStationResource;
use Src\Models\PetrolStation;
use Illuminate\Http\Request;

/**
 * API Controller for Petrol Station CRUD operations.
 */
class PetrolStationController extends Controller
{
    /**
     * Constructor.
     *
     * @param PetrolStationServiceInterface $service
     */
    public function __construct(
        private readonly PetrolStationServiceInterface $service
    ) {
        //
    }

    /**
     * Display a paginated list of Petrol Stations.
     *
     * @param PaginatedIndexRequest $request
     * @return AnonymousResourceCollection
     */
    public function index(PaginatedIndexRequest $request): AnonymousResourceCollection
    {
        $pageSize = $request->getSize();
        $pageNumber = $request->getPage();
        $pagination = $request->getPagination();

        $records = $this->service->getStations(
            $pageNumber,
            $pageSize,
            $pagination
        );

        return PetrolStationResource::collection($records);
    }

    /**
     * Store a newly created Petrol Station.
     *
     * @param PetrolStationRequest $request
     * @return PetrolStationResource
     */
    public function store(PetrolStationRequest $request): PetrolStationResource
    {
        $entity = $this->service->createFromRequest($request);

        return new PetrolStationResource($entity);
    }

    /**
     * Display the specified Petrol Station.
     *
     * @param int $id
     * @return PetrolStationResource
     */
    public function show(int $id): PetrolStationResource
    {
        $entity = PetrolStation::findOrFail($id);

        return new PetrolStationResource($entity);
    }

    /**
     * Update the specified Petrol Station.
     *
     * @param PetrolStationRequest $request
     * @param int $id
     * @return PetrolStationResource
     */
    public function update(PetrolStationRequest $request, int $id): PetrolStationResource
    {
        $entity = $this->service->updateFromRequest($id, $request);

        return new PetrolStationResource($entity);
    }

    /**
     * Delete the specified Petrol Station.
     *
     * @param int $id
     * @return PetrolStationResource
     */
    public function destroy(int $id): PetrolStationResource
    {
        $entity = PetrolStation::findOrFail($id);
        $entity->delete();

        return new PetrolStationResource($entity);
    }

    /**
     * Get nearby petrol stations.
     *
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function nearby(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'lat' => ['required', 'numeric'],
            'lng' => ['required', 'numeric'],
            'radius' => ['nullable', 'numeric'],
        ]);

        $stations = $this->service->getNearbyStations(
            $request->lat,
            $request->lng,
            $request->radius ?? 10
        );

        return PetrolStationResource::collection($stations);
    }
}