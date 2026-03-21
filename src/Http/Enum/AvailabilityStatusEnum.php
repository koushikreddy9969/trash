<?php

namespace Src\Http\Enum;

enum AvailabilityStatusEnum: string
{
    case ONLINE = 'online';
    case OFFLINE = 'offline';
}