<?php

namespace Src\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Contracts\Services\RiderAssignmentServiceInterface;
use Src\Models\RiderAssignment;
use Src\Models\Rider;
use Src\Models\Order;
use Src\Services\Concerns\HasPagination;
use Src\Http\Enum\AssignmentStatusEnum;

/**
 * Service responsible for handling business logic
 * related to Rider Assignment.
 */
class RiderAssignmentService implements RiderAssignmentServiceInterface
{
    use HasPagination;

    /**
     * Assign nearest riders (basic version)
     */
    public function assignNearestRiders(int $orderId)
    {
        $order = Order::findOrFail($orderId);

        $riders = Rider::query()
            ->where('availability_status', 'online')
            ->whereNull('current_order_id')
            ->get();

        foreach ($riders as $rider) {
            $this->createAssignment(
                $order->id,
                $rider->id,
                0, // you can calculate distance later
                $rider->lat,
                $rider->lng
            );
        }

        return true;
    }

    /**
     * Create assignment
     */
    public function createAssignment(
        int $orderId,
        int $riderId,
        float $distance,
        float $lat,
        float $lng
    ): RiderAssignment {
        $assignment = new RiderAssignment;

        $assignment->order_id = $orderId;
        $assignment->rider_id = $riderId;
        $assignment->rider_lat = $lat;
        $assignment->rider_lng = $lng;
        $assignment->distance_km = $distance;
        $assignment->status = AssignmentStatusEnum::PENDING;

        $assignment->assigned_at = now();

        $assignment->save();

        return $assignment;
    }

    /**
     * Accept assignment
     */
    public function acceptAssignment(int $assignmentId): RiderAssignment
    {
        $assignment = RiderAssignment::findOrFail($assignmentId);

        $assignment->status = AssignmentStatusEnum::ACCEPTED;
        $assignment->accepted_at = now();
        $assignment->save();

        return $assignment->fresh();
    }

    /**
     * Reject assignment
     */
    public function rejectAssignment(int $assignmentId): RiderAssignment
    {
        $assignment = RiderAssignment::findOrFail($assignmentId);

        $assignment->status = AssignmentStatusEnum::REJECTED;
        $assignment->rejected_at = now();
        $assignment->save();

        return $assignment->fresh();
    }

    /**
     * Get assignments by order
     */
    public function getAssignmentsByOrder(int $orderId)
    {
        return RiderAssignment::query()
            ->where('order_id', $orderId)
            ->get();
    }

    /**
     * Get assignments by rider (paginated)
     */
    public function getAssignmentsByRider(
        int $riderId
    ): LengthAwarePaginator {
        return $this->getPaginatedResults(
            RiderAssignment::query()->where('rider_id', $riderId),
            1,
            10,
            null,
            true
        );
    }
}