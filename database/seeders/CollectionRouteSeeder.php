<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CollectionRoute;

class CollectionRouteSeeder extends Seeder
{
    public function run(): void
    {
        $routes = [
            [
                'record_key' => 'CR-001',
                'area' => 'Area 1-Zone A',
                'route_number' => 'Route 01',
                'status' => 'Active',
                'progress' => 50,
                'team' => 'Team Alpha',
            ],
            [
                'record_key' => 'CR-002',
                'area' => 'Area 1-Zone B',
                'route_number' => 'Route 02',
                'status' => 'Active',
                'progress' => 45,
                'team' => 'Team Alpha',
            ],
            [
                'record_key' => 'CR-003',
                'area' => 'Area 1-Zone A',
                'route_number' => 'Route 03',
                'status' => 'Active',
                'progress' => 65,
                'team' => 'Team Alpha',
            ],
            [
                'record_key' => 'CR-004',
                'area' => 'Area 1-Zone A',
                'route_number' => 'Route 04',
                'status' => 'Active',
                'progress' => 30,
                'team' => 'Team Alpha',
            ],
            [
                'record_key' => 'CR-005',
                'area' => 'Area 1-Zone A',
                'route_number' => 'Route 05',
                'status' => 'Completed',
                'progress' => 100,
                'team' => 'Team Alpha',
            ],
            [
                'record_key' => 'CR-006',
                'area' => 'Area 1-Zone A',
                'route_number' => 'Route 06',
                'status' => 'Active',
                'progress' => 15,
                'team' => 'Team Alpha',
            ],
            [
                'record_key' => 'CR-007',
                'area' => 'Area 1-Zone A',
                'route_number' => 'Route 01',
                'status' => 'Completed',
                'progress' => 100,
                'team' => 'Team Alpha',
            ],
            [
                'record_key' => 'CR-008',
                'area' => 'Area 2-Zone B',
                'route_number' => 'Route 02',
                'status' => 'Delayed',
                'progress' => 45,
                'team' => 'Team Delta',
            ],
            [
                'record_key' => 'CR-009',
                'area' => 'Area 2-Zone A',
                'route_number' => 'Route 01',
                'status' => 'Delayed',
                'progress' => 20,
                'team' => 'Team Delta',
            ],
            [
                'record_key' => 'CR-010',
                'area' => 'Area 3-Zone C',
                'route_number' => 'Route 01',
                'status' => 'Delayed',
                'progress' => 80,
                'team' => 'Team Gamma',
            ],
        ];

        foreach ($routes as $route) {
            CollectionRoute::updateOrCreate(
                ['record_key' => $route['record_key']],
                $route
            );
        }
    }
}