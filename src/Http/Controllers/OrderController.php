<?php

namespace Src\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Src\Contracts\Services\OrderServiceInterface;
use Src\Http\Requests\OrderRequest;
use Src\Http\Requests\PaginatedIndexRequest;
use Src\Http\Resources\OrderResource;
use Src\Models\Order;

class OrderController extends Controller
{
    /**
     * @param OrderServiceInterface $service
     */
    public function __construct(
        private readonly OrderServiceInterface $service
    ) {
    }

    /**
     * @param PaginatedIndexRequest $request
     * @return AnonymousResourceCollection
     */
    public function index(PaginatedIndexRequest $request): AnonymousResourceCollection
    {
        $deleted = $request->getDeleted();
        $pageSize = $request->getSize();
        $pageNumber = $request->getPage();
        $pagination = $request->getPagination();

        $records = $this->service->getOrders(
            $pageNumber,
            $pageSize,
            $deleted,
            $pagination
        );

        return OrderResource::collection($records);
    }

    /**
     * @param OrderRequest $request
     * @return OrderResource
     */
    public function store(OrderRequest $request): OrderResource
    {
        $entity = $this->service->createFromRequest($request);

        return new OrderResource($entity);
    }

    /**
     * @param int $id
     * @return OrderResource
     */
    public function show(int $id): OrderResource
    {
        $entity = Order::with(['user', 'petrolStation'])->findOrFail($id);

        return new OrderResource($entity);
    }

    /**
     * @param OrderRequest $request
     * @param int $id
     * @return OrderResource
     */
    public function update(OrderRequest $request, int $id): OrderResource
    {
        $entity = $this->service->updateFromRequest($id, $request);

        return new OrderResource($entity);
    }

    /**
     * @param int $id
     * @return OrderResource
     */
    public function destroy(int $id): OrderResource
    {
        $entity = Order::findOrFail($id);
        $entity->delete();

        return new OrderResource($entity);
    }

    /**
     * @param Request $request
     * @param int $id
     * @return OrderResource
     */
    public function updateStatus(Request $request, int $id): OrderResource
    {
        $data = $request->validate([
            'status' => ['required', 'string'],
        ]);

        $entity = $this->service->updateStatus($id, $data['status']);

        return new OrderResource($entity);
    }
}