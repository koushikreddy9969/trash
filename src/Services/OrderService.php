<?php

namespace Src\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Contracts\Services\OrderServiceInterface;
use Src\Http\Enum\OrderStatusEnum;
use Src\Http\Requests\OrderRequest;
use Src\Models\Order;
use Src\Models\PetrolStation;
use Src\Services\Concerns\HasPagination;

class OrderService implements OrderServiceInterface
{
    use HasPagination;

    /**
     * Create a new Order with automatic station assignment and price calculation.
     *
     * @param OrderRequest $request
     * @return Order
     */
    public function createFromRequest(OrderRequest $request): Order
    {
        $station = $this->findNearestStation($request->lat, $request->lng);

        $fuelPrices = $station->fuel_prices;
        $pricePerLiter = $fuelPrices[$request->fuel_type] ?? 0;

        if ($pricePerLiter <= 0) {
            throw new \RuntimeException('Fuel price not available for selected type');
        }

        $totalPrice = $request->quantity * $pricePerLiter;

        $order = new Order();

        $order->user_id = auth()->id();
        $order->petrol_station_id = $station->id;
        $order->fuel_type = $request->fuel_type;
        $order->quantity = $request->quantity;
        $order->price_per_liter = $pricePerLiter;
        $order->total_price = $totalPrice;
        $order->delivery_address = $request->delivery_address;
        $order->lat = $request->lat;
        $order->lng = $request->lng;

        $order->save();

        return $order;
    }

    /**
     * Update delivery details of an existing Order.
     *
     * @param int $id
     * @param OrderRequest $request
     * @return Order
     */
    public function updateFromRequest(int $id, OrderRequest $request): Order
    {
        $order = Order::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $order->delivery_address = $request->delivery_address;
        $order->lat = $request->lat;
        $order->lng = $request->lng;

        $order->save();

        return $order->fresh();
    }

    /**
     * Retrieve paginated Orders with relations.
     *
     * @param int $pageNumber
     * @param int $pageSize
     * @param bool|null $deleted
     * @param bool|null $pagination
     * @return LengthAwarePaginator
     */
    public function getOrders(
        int $pageNumber = 1,
        int $pageSize = 10,
        ?bool $deleted = null,
        ?bool $pagination = null
    ): LengthAwarePaginator {
        return $this->getPaginatedResults(
            Order::query()->with(['user', 'petrolStation']),
            $pageNumber,
            $pageSize,
            $deleted,
            $pagination
        );
    }

    /**
     * Update the status of an Order.
     *
     * @param int $id
     * @param string $status
     * @return Order
     */
    public function updateStatus(int $id, string $status): Order
    {
        $order = Order::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if (!in_array($status, array_column(OrderStatusEnum::cases(), 'value'))) {
            throw new \InvalidArgumentException('Invalid order status');
        }

        $order->status = $status;
        $order->save();

        return $order->fresh();
    }

    /**
     * Find the nearest PetrolStation using Haversine formula.
     *
     * @param float $lat
     * @param float $lng
     * @return PetrolStation
     */
    private function findNearestStation(float $lat, float $lng): PetrolStation
    {
        return PetrolStation::selectRaw(
            "*, 
            (6371 * acos(
                cos(radians(?)) 
                * cos(radians(latitude)) 
                * cos(radians(longitude) - radians(?)) 
                + sin(radians(?)) 
                * sin(radians(latitude))
            )) AS distance",
            [$lat, $lng, $lat]
        )
            ->orderBy('distance')
            ->firstOrFail();
    }
}
