<?php

namespace Src\Http\Enum;

enum RiderStatusEnum: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
}