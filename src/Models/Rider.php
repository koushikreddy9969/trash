<?php

namespace Src\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Src\Http\Enum\AvailabilityStatusEnum;
use Src\Http\Enum\RiderStatusEnum;

class Rider extends Model
{
    use SoftDeletes;

    protected $table = 'riders';

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'vehicle_name',
        'vehicle_number',
        'license_number',
        'license_document',
        'rc_document',
        'insurance_document',
        'availability_status',
        'rider_status',
        'lat',
        'lng',
        'current_order_id',
        'last_active_at',
    ];

    protected $casts = [
        'availability_status' => AvailabilityStatusEnum::class,
        'rider_status' => RiderStatusEnum::class,
        'lat' => 'float',
        'lng' => 'float',
        'last_active_at' => 'datetime',
    ];

    /**
     * Rider belongs to User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Rider current active order
     */
    public function currentOrder(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'current_order_id');
    }

    /**
     * Rider assignments (history)
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(RiderAssignment::class);
    }
}