<?php

namespace Src\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Src\Contracts\Services\RiderAssignmentServiceInterface;
use Src\Http\Requests\PaginatedIndexRequest;
use Src\Http\Requests\RiderAssignmentRequest;
use Src\Http\Resources\RiderAssignmentResource;
use Src\Models\RiderAssignment;

/**
 * API Controller for Rider Assignment operations.
 */
class RiderAssignmentController extends Controller
{
    /**
     * Constructor.
     */
    public function __construct(
        private readonly RiderAssignmentServiceInterface $service
    ) {
        //
    }

    /**
     * Display assignments by rider (paginated).
     */
    public function index(
        PaginatedIndexRequest $request,
        int $riderId
    ): AnonymousResourceCollection {
        $records = $this->service->getAssignmentsByRider($riderId);

        return RiderAssignmentResource::collection($records);
    }

    /**
     * Store a new assignment.
     */
    public function store(RiderAssignmentRequest $request): RiderAssignmentResource
    {
        $data = $request->validated();

        $entity = $this->service->createAssignment(
            $data['order_id'],
            $data['rider_id'],
            $data['distance_km'],
            $data['rider_lat'],
            $data['rider_lng']
        );

        return new RiderAssignmentResource($entity);
    }

    /**
     * Display assignments for a specific order.
     */
    public function showByOrder(int $orderId): AnonymousResourceCollection
    {
        $records = $this->service->getAssignmentsByOrder($orderId);

        return RiderAssignmentResource::collection($records);
    }

    /**
     * Accept assignment.
     */
    public function accept(int $id): RiderAssignmentResource
    {
        $entity = $this->service->acceptAssignment($id);

        return new RiderAssignmentResource($entity);
    }

    /**
     * Reject assignment.
     */
    public function reject(int $id): RiderAssignmentResource
    {
        $entity = $this->service->rejectAssignment($id);

        return new RiderAssignmentResource($entity);
    }

    /**
     * Auto assign nearest riders.
     */
    public function assignNearest(int $orderId)
    {
        $this->service->assignNearestRiders($orderId);

        return response()->json([
            'message' => 'Riders assigned successfully'
        ]);
    }

    /**
     * Delete assignment (optional).
     */
    public function destroy(int $id): RiderAssignmentResource
    {
        $entity = RiderAssignment::findOrFail($id);
        $entity->delete();

        return new RiderAssignmentResource($entity);
    }
}