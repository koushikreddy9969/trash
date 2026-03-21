<?php

namespace Src\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PetrolStation extends Model
{
    use SoftDeletes;

    protected $table = 'petrol_stations';

    protected $fillable = [
        'name',
        'brand',
        'latitude',
        'longitude',
        'address',
        'fuel_prices',
    ];

    protected $casts = [
        'fuel_prices' => 'array',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
