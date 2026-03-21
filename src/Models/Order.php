<?php

namespace Src\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Src\Http\Enum\OrderStatusEnum;
use Src\Http\Enum\FuelTypeEnum;

class Order extends Model
{
    use SoftDeletes;

    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'fuel_type',
        'quantity',
        'price_per_liter',
        'total_price',
        'delivery_address',
        'lat',
        'lng',
        'status',
    ];

    /**
     * Cast enums (recommended)
     */
    protected $casts = [
        'fuel_type' => FuelTypeEnum::class,
        'status' => OrderStatusEnum::class,
    ];

    /**
     * Relationship: Order belongs to User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function petrolStation(): BelongsTo
    {
        return $this->belongsTo(PetrolStation::class);
    }
}
