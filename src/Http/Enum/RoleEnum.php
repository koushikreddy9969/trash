<?php

namespace Src\Http\Enum;

enum RoleEnum: string
{
    case CUSTOMER = 'customer';
    case RIDER = 'rider';
    case PETROL_STATION_ADMIN = 'petrol_station_admin';
}