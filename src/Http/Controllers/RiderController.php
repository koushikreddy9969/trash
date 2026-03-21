<?php

namespace Src\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Src\Contracts\Services\RiderServiceInterface;
use Src\Http\Requests\RiderRequest;
use Src\Http\Requests\PaginatedIndexRequest;
use Src\Http\Resources\RiderResource;
use Src\Models\Rider;

/**
 * API Controller for Rider CRUD operations.
 */
class RiderController extends Controller
{
    /**
     * Constructor.
     */
    public function __construct(
        private readonly RiderServiceInterface $service
    ) {
        //
    }

    /**
     * Display a paginated list of Riders.
     */
    public function index(PaginatedIndexRequest $request): AnonymousResourceCollection
    {
        $deleted = $request->getDeleted();
        $pageSize = $request->getSize();
        $pageNumber = $request->getPage();
        $pagination = $request->getPagination();

        $records = $this->service->getRiders(
            $pageNumber,
            $pageSize,
            $deleted,
            $pagination
        );

        return RiderResource::collection($records);
    }

    /**
     * Store a newly created Rider.
     */
    public function store(RiderRequest $request): RiderResource
    {
        $entity = $this->service->createFromRequest($request);

        return new RiderResource($entity);
    }

    /**
     * Display the specified Rider.
     */
    public function show(int $id): RiderResource
    {
        $entity = Rider::findOrFail($id);

        return new RiderResource($entity);
    }

    /**
     * Update the specified Rider.
     */
    public function update(RiderRequest $request, int $id): RiderResource
    {
        $entity = $this->service->updateFromRequest($id, $request);

        return new RiderResource($entity);
    }

    /**
     * Soft delete the specified Rider.
     */
    public function destroy(int $id): RiderResource
    {
        $entity = Rider::findOrFail($id);
        $entity->delete();

        return new RiderResource($entity);
    }

    /**
     * Get available riders
     */
    public function available(): AnonymousResourceCollection
    {
        $records = $this->service->getAvailableRiders();

        return RiderResource::collection($records);
    }

    /**
     * Accept order
     */
    public function accept(int $riderId, int $orderId): RiderResource
    {
        $entity = $this->service->acceptOrder($riderId, $orderId);

        return new RiderResource($entity);
    }

    /**
     * Pickup order
     */
    public function pickup(int $riderId, int $orderId): RiderResource
    {
        $entity = $this->service->pickupOrder($riderId, $orderId);

        return new RiderResource($entity);
    }

    /**
     * Deliver order
     */
    public function deliver(int $riderId, int $orderId): RiderResource
    {
        $entity = $this->service->deliverOrder($riderId, $orderId);

        return new RiderResource($entity);
    }
}