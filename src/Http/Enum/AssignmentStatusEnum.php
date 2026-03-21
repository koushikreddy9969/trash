<?php

namespace Src\Http\Enum;

enum AssignmentStatusEnum: string
{
    case PENDING = 'pending';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
}