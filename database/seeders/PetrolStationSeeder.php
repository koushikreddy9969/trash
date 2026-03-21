<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Models\PetrolStation;

class PetrolStationSeeder extends Seeder
{
    public function run(): void
    {
        $stations = [
            [
                'name' => 'Indian Oil - Uppal Depot',
                'brand' => 'Indian Oil',
                'latitude' => 17.4058,
                'longitude' => 78.5591,
                'address' => 'Uppal Depot, Hyderabad',
                'fuel_prices' => [
                    'petrol' => 109.70,
                    'diesel' => 97.85,
                ],
            ],
            [
                'name' => 'HP Petrol Pump - Uppal Ring Road',
                'brand' => 'HP',
                'latitude' => 17.4009,
                'longitude' => 78.5615,
                'address' => 'Uppal Ring Road, Hyderabad',
                'fuel_prices' => [
                    'petrol' => 109.80,
                    'diesel' => 97.95,
                ],
            ],
            [
                'name' => 'Bharat Petroleum - Survey of India',
                'brand' => 'BP',
                'latitude' => 17.3972,
                'longitude' => 78.5540,
                'address' => 'Survey of India, Uppal',
                'fuel_prices' => [
                    'petrol' => 109.60,
                    'diesel' => 97.75,
                ],
            ],
            [
                'name' => 'Indian Oil - Peerzadiguda',
                'brand' => 'Indian Oil',
                'latitude' => 17.4145,
                'longitude' => 78.5742,
                'address' => 'Peerzadiguda, Hyderabad',
                'fuel_prices' => [
                    'petrol' => 109.65,
                    'diesel' => 97.80,
                ],
            ],
            [
                'name' => 'HP Petrol Pump - Boduppal Main Road',
                'brand' => 'HP',
                'latitude' => 17.4168,
                'longitude' => 78.5789,
                'address' => 'Boduppal Main Road',
                'fuel_prices' => [
                    'petrol' => 109.90,
                    'diesel' => 98.00,
                ],
            ],
            [
                'name' => 'Bharat Petroleum - Boduppal Cross Road',
                'brand' => 'BP',
                'latitude' => 17.4189,
                'longitude' => 78.5825,
                'address' => 'Boduppal Cross Road',
                'fuel_prices' => [
                    'petrol' => 109.55,
                    'diesel' => 97.70,
                ],
            ],
            [
                'name' => 'Indian Oil - Chengicherla',
                'brand' => 'Indian Oil',
                'latitude' => 17.4203,
                'longitude' => 78.5902,
                'address' => 'Chengicherla Road',
                'fuel_prices' => [
                    'petrol' => 109.75,
                    'diesel' => 97.90,
                ],
            ],
            [
                'name' => 'HP Petrol Pump - Medipally',
                'brand' => 'HP',
                'latitude' => 17.4102,
                'longitude' => 78.5708,
                'address' => 'Medipally, Hyderabad',
                'fuel_prices' => [
                    'petrol' => 109.85,
                    'diesel' => 98.05,
                ],
            ],
        ];

        foreach ($stations as $station) {
            PetrolStation::create($station);
        }
    }
}