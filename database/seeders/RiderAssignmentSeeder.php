<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Models\RiderAssignment;
use Src\Http\Enum\AssignmentStatusEnum;

class RiderAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        RiderAssignment::truncate();

        RiderAssignment::insert([
            [
                'order_id' => 1,
                'rider_id' => 1,
                'rider_lat' => 17.385044,
                'rider_lng' => 78.486671,
                'distance_km' => 2.1,
                'status' => AssignmentStatusEnum::PENDING->value,
                'assigned_at' => now(),
                'accepted_at' => null,
                'rejected_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 1,
                'rider_id' => 2,
                'rider_lat' => 17.395044,
                'rider_lng' => 78.496671,
                'distance_km' => 1.8,
                'status' => AssignmentStatusEnum::ACCEPTED->value,
                'assigned_at' => now(),
                'accepted_at' => now(),
                'rejected_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 2,
                'rider_id' => 3,
                'rider_lat' => 17.405044,
                'rider_lng' => 78.506671,
                'distance_km' => 3.5,
                'status' => AssignmentStatusEnum::REJECTED->value,
                'assigned_at' => now(),
                'accepted_at' => null,
                'rejected_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}