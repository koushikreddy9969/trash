<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Models\Rider;
use Src\Http\Enum\AvailabilityStatusEnum;
use Src\Http\Enum\RiderStatusEnum;

class RiderSeeder extends Seeder
{
    public function run(): void
    {
        Rider::truncate();

        Rider::insert([
            [
                'user_id' => 6, 
                'name' => 'Rider 1',
                'vehicle_name' => 'Honda Activa',
                'vehicle_number' => 'AP09AB1234',
                'license_number' => 'DLRIDER001',
                'availability_status' => AvailabilityStatusEnum::ONLINE->value,
                'rider_status' => RiderStatusEnum::APPROVED->value,
                'lat' => 17.385044,
                'lng' => 78.486671,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 7,
                'name' => 'Rider 2',
                'vehicle_name' => 'TVS Jupiter',
                'vehicle_number' => 'AP10CD5678',
                'license_number' => 'DLRIDER002',
                'availability_status' => AvailabilityStatusEnum::ONLINE->value,
                'rider_status' => RiderStatusEnum::APPROVED->value,
                'lat' => 17.395044,
                'lng' => 78.496671,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 8,
                'name' => 'Rider 3',
                'vehicle_name' => 'Bajaj Pulsar',
                'vehicle_number' => 'AP11EF9012',
                'license_number' => 'DLRIDER003',
                'availability_status' => AvailabilityStatusEnum::OFFLINE->value,
                'rider_status' => RiderStatusEnum::PENDING->value,
                'lat' => 17.405044,
                'lng' => 78.506671,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 9,
                'name' => 'Rider 4',
                'vehicle_name' => 'Hero Splendor',
                'vehicle_number' => 'AP12GH3456',
                'license_number' => 'DLRIDER004',
                'availability_status' => AvailabilityStatusEnum::ONLINE->value,
                'rider_status' => RiderStatusEnum::APPROVED->value,
                'lat' => 17.415044,
                'lng' => 78.516671,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 10,
                'name' => 'Rider 5',
                'vehicle_name' => 'Suzuki Access',
                'vehicle_number' => 'AP13IJ7890',
                'license_number' => 'DLRIDER005',
                'availability_status' => AvailabilityStatusEnum::ONLINE->value,
                'rider_status' => RiderStatusEnum::APPROVED->value,
                'lat' => 17.425044,
                'lng' => 78.526671,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}