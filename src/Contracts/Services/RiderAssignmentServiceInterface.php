<?php

namespace Src\Contracts\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Models\RiderAssignment;

/**
 * Interface for handling Rider Assignment logic.
 */
interface RiderAssignmentServiceInterface
{
    /**
     * Assign nearest rider(s) to an order
     */
    public function assignNearestRiders(
        int $orderId
    );

    /**
     * Create assignment record
     */
    public function createAssignment(
        int $orderId,
        int $riderId,
        float $distance,
        float $lat,
        float $lng
    ): RiderAssignment;

    /**
     * Accept assignment
     */
    public function acceptAssignment(
        int $assignmentId
    ): RiderAssignment;

    /**
     * Reject assignment
     */
    public function rejectAssignment(
        int $assignmentId
    ): RiderAssignment;

    /**
     * Get assignments for an order
     */
    public function getAssignmentsByOrder(
        int $orderId
    );

    /**
     * Get assignments for a rider
     */
    public function getAssignmentsByRider(
        int $riderId
    ): LengthAwarePaginator;
}