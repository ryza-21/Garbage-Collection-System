<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\CollectionArea;

class CollectionAreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            [
                'zone_name' => 'Zone 1',
                'route_description' => 'Main Road → Riverside → Block A',
                'collection_day' => 'Monday',
                'frequency' => 'Weekly',
                'status' => 'Active',
            ],
            [
                'zone_name' => 'Zone 2',
                'route_description' => 'Market Road → Purok 2 → Block B',
                'collection_day' => 'Tuesday',
                'frequency' => 'Weekly',
                'status' => 'Active',
            ],
            [
                'zone_name' => 'Zone 3',
                'route_description' => 'School Road → Purok 3 → Block C',
                'collection_day' => 'Wednesday',
                'frequency' => 'Weekly',
                'status' => 'Active',
            ],
            [
                'zone_name' => 'Zone 4',
                'route_description' => 'Coastal Road → Block D',
                'collection_day' => 'Thursday',
                'frequency' => 'Weekly',
                'status' => 'Inactive',
            ],
        ];

        foreach ($areas as $area) {
            CollectionArea::updateOrCreate(
                [
                    'zone_name' => $area['zone_name'],
                    'route_description' => $area['route_description'],
                ],
                $area
            );
        }
    }
}
