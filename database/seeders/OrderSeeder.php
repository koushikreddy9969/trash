<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Models\Order;
use Src\Models\PetrolStation;
use Src\Http\Enum\OrderStatusEnum;
use Src\Http\Enum\FuelTypeEnum;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $station1 = PetrolStation::find(1);
        $station2 = PetrolStation::find(2);
        $station3 = PetrolStation::find(3);
        $station4 = PetrolStation::find(4);
        $station5 = PetrolStation::find(5);

        Order::create([
            'user_id' => 1,
            'petrol_station_id' => $station1->id,
            'fuel_type' => FuelTypeEnum::PETROL->value,
            'quantity' => 5,
            'price_per_liter' => $station1->fuel_prices['petrol'],
            'total_price' => 5 * $station1->fuel_prices['petrol'],
            'delivery_address' => 'Uppal, Hyderabad',
            'lat' => 17.4060,
            'lng' => 78.5600,
            'status' => OrderStatusEnum::PENDING->value,
        ]);

        Order::create([
            'user_id' => 2,
            'petrol_station_id' => $station2->id,
            'fuel_type' => FuelTypeEnum::DIESEL->value,
            'quantity' => 10,
            'price_per_liter' => $station2->fuel_prices['diesel'],
            'total_price' => 10 * $station2->fuel_prices['diesel'],
            'delivery_address' => 'Uppal Ring Road',
            'lat' => 17.4010,
            'lng' => 78.5610,
            'status' => OrderStatusEnum::ACCEPTED->value,
        ]);

        Order::create([
            'user_id' => 3,
            'petrol_station_id' => $station3->id,
            'fuel_type' => FuelTypeEnum::PETROL->value,
            'quantity' => 3,
            'price_per_liter' => $station3->fuel_prices['petrol'],
            'total_price' => 3 * $station3->fuel_prices['petrol'],
            'delivery_address' => 'Survey of India, Uppal',
            'lat' => 17.3975,
            'lng' => 78.5545,
            'status' => OrderStatusEnum::RIDER_ASSIGNED->value,
        ]);

        Order::create([
            'user_id' => 4,
            'petrol_station_id' => $station4->id,
            'fuel_type' => FuelTypeEnum::DIESEL->value,
            'quantity' => 7,
            'price_per_liter' => $station4->fuel_prices['diesel'],
            'total_price' => 7 * $station4->fuel_prices['diesel'],
            'delivery_address' => 'Peerzadiguda',
            'lat' => 17.4148,
            'lng' => 78.5745,
            'status' => OrderStatusEnum::ON_THE_WAY->value,
        ]);

        Order::create([
            'user_id' => 5,
            'petrol_station_id' => $station5->id,
            'fuel_type' => FuelTypeEnum::PETROL->value,
            'quantity' => 8,
            'price_per_liter' => $station5->fuel_prices['petrol'],
            'total_price' => 8 * $station5->fuel_prices['petrol'],
            'delivery_address' => 'Boduppal',
            'lat' => 17.4170,
            'lng' => 78.5790,
            'status' => OrderStatusEnum::DELIVERED->value,
        ]);
    }
}