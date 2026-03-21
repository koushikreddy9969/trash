<?php

namespace Src\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Src\Http\Enum\AssignmentStatusEnum;

class RiderAssignment extends Model
{
    protected $table = 'rider_assignments';

    protected $fillable = [
        'order_id',
        'rider_id',
        'rider_lat',
        'rider_lng',
        'distance_km',
        'status',
        'assigned_at',
        'accepted_at',
        'rejected_at',
    ];

    protected $casts = [
        'status' => AssignmentStatusEnum::class,
        'assigned_at' => 'datetime',
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
        'rider_lat' => 'float',
        'rider_lng' => 'float',
        'distance_km' => 'float',
    ];

    /**
     * Assignment belongs to Rider
     */
    public function rider(): BelongsTo
    {
        return $this->belongsTo(Rider::class);
    }

    /**
     * Assignment belongs to Order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}