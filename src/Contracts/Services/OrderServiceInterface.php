<?php

namespace Src\Contracts\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Http\Requests\OrderRequest;
use Src\Models\Order;

/**
 * Interface for handling Order service operations.
 */
interface OrderServiceInterface
{
    /**
     * Create a new Order from request data.
     * (Auto assigns nearest petrol station and calculates price)
     *
     * @param OrderRequest $request
     * @return Order
     */
    public function createFromRequest(
        OrderRequest $request
    ): Order;

    /**
     * Update an existing Order.
     *
     * @param int $id
     * @param OrderRequest $request
     * @return Order
     */
    public function updateFromRequest(
        int $id,
        OrderRequest $request
    ): Order;

    /**
     * Retrieve paginated Orders.
     *
     * @param int       $pageNumber
     * @param int       $pageSize
     * @param bool|null $deleted
     * @param bool|null $pagination
     *
     * @return LengthAwarePaginator
     */
    public function getOrders(
        int $pageNumber = 1,
        int $pageSize = 10,
        ?bool $deleted = null,
        ?bool $pagination = null
    ): LengthAwarePaginator;

    /**
     * Update order status.
     *
     * @param int $id
     * @param string $status
     * @return Order
     */
    public function updateStatus(int $id, string $status): Order;
}
