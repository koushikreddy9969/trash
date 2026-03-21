<?php

namespace Src\Contracts\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Http\Requests\RiderRequest;
use Src\Models\Rider;

/**
 * Interface for handling Rider service operations.
 */
interface RiderServiceInterface
{
    /**
     * Create a new Rider from request data.
     *
     * @param RiderRequest $request
     * @return Rider
     */
    public function createFromRequest(
        RiderRequest $request
    ): Rider;

    /**
     * Update an existing Rider.
     *
     * @param int $id
     * @param RiderRequest $request
     * @return Rider
     */
    public function updateFromRequest(
        int $id,
        RiderRequest $request
    ): Rider;

    /**
     * Retrieve paginated Riders.
     *
     * @param int       $pageNumber
     * @param int       $pageSize
     * @param bool|null $deleted
     * @param bool|null $pagination
     *
     * @return LengthAwarePaginator
     */
    public function getRiders(
        int $pageNumber = 1,
        int $pageSize = 10,
        ?bool $deleted = null,
        ?bool $pagination = null
    ): LengthAwarePaginator;

    /**
     * Get available riders (online & not assigned to any order)
     *
     * @return mixed
     */
    public function getAvailableRiders();

    /**
     * Assign order to rider (accept order)
     *
     * @param int $riderId
     * @param int $orderId
     * @return Rider
     */
    public function acceptOrder(
        int $riderId,
        int $orderId
    ): Rider;

    /**
     * Mark order as picked up
     *
     * @param int $riderId
     * @param int $orderId
     * @return Rider
     */
    public function pickupOrder(
        int $riderId,
        int $orderId
    ): Rider;

    /**
     * Mark order as delivered
     *
     * @param int $riderId
     * @param int $orderId
     * @return Rider
     */
    public function deliverOrder(
        int $riderId,
        int $orderId
    ): Rider;
}