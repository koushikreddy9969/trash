<?php

namespace Src\Http\Enum;

enum OrderStatusEnum: string
{
    case PENDING = 'pending';
    case ACCEPTED = 'accepted';
    case RIDER_ASSIGNED = 'rider_assigned';
    case PICKED_UP = 'picked_up';
    case ON_THE_WAY = 'on_the_way';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';
}