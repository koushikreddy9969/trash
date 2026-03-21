<?php

namespace Src\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Contracts\Services\RiderServiceInterface;
use Src\Http\Requests\RiderRequest;
use Src\Models\Rider;
use Src\Services\Concerns\HasPagination;
use Src\Models\Order;
use Src\Http\Enum\OrderStatusEnum;

/**
 * Service responsible for handling business logic
 * related to Rider entities.
 */
class RiderService implements RiderServiceInterface
{
    use HasPagination;

    public function createFromRequest(RiderRequest $request): Rider
    {
        $rider = new Rider();
        $rider->user_id = auth()->id();

        $rider->name = $request->name;
        $rider->vehicle_name = $request->vehicle_name;
        $rider->vehicle_number = $request->vehicle_number;

        $rider->license_number = $request->license_number;
        $rider->license_document = $request->license_document;
        $rider->rc_document = $request->rc_document;
        $rider->insurance_document = $request->insurance_document;

        $rider->availability_status = $request->availability_status;
        $rider->rider_status = $request->rider_status;

        $rider->lat = $request->lat;
        $rider->lng = $request->lng;
        $rider->current_order_id = $request->current_order_id;

        $rider->last_active_at = $request->last_active_at;

        $rider->save();

        return $rider;
    }

    public function updateFromRequest(int $id, RiderRequest $request): Rider
    {
        $rider = Rider::findOrFail($id);
        $rider->user_id = auth()->id();

        $rider->name = $request->name;
        $rider->vehicle_name = $request->vehicle_name;
        $rider->vehicle_number = $request->vehicle_number;

        $rider->license_number = $request->license_number;
        $rider->license_document = $request->license_document;
        $rider->rc_document = $request->rc_document;
        $rider->insurance_document = $request->insurance_document;

        $rider->availability_status = $request->availability_status;
        $rider->rider_status = $request->rider_status;

        $rider->lat = $request->lat;
        $rider->lng = $request->lng;
        $rider->current_order_id = $request->current_order_id;

        $rider->last_active_at = $request->last_active_at;

        $rider->save();

        return $rider->fresh();
    }

    public function getRiders(
        int $pageNumber = 1,
        int $pageSize = 10,
        ?bool $deleted = null,
        ?bool $pagination = null
    ): LengthAwarePaginator {
        return $this->getPaginatedResults(
            Rider::query(),
            $pageNumber,
            $pageSize,
            $deleted,
            $pagination
        );
    }

    public function getAvailableRiders()
    {
        return Rider::query()
            ->where('availability_status', 'online')
            ->whereNull('current_order_id')
            ->get();
    }

    /**
     * Accept order (FIXED name)
     */
    public function acceptOrder(int $riderId, int $orderId): Rider
    {
        $rider = Rider::findOrFail($riderId);
        $order = Order::findOrFail($orderId);

        $rider->current_order_id = $order->id;
        $rider->save();

        $order->status = OrderStatusEnum::ACCEPTED;
        $order->save();

        return $rider->fresh();
    }

    public function pickupOrder(int $riderId, int $orderId): Rider
    {
        $order = Order::findOrFail($orderId);

        $order->status = OrderStatusEnum::PICKED_UP;
        $order->save();

        return Rider::findOrFail($riderId);
    }

    public function deliverOrder(int $riderId, int $orderId): Rider
    {
        $rider = Rider::findOrFail($riderId);
        $order = Order::findOrFail($orderId);

        $order->status = OrderStatusEnum::DELIVERED;
        $order->save();

        $rider->current_order_id = null;
        $rider->save();

        return $rider->fresh();
    }
}
