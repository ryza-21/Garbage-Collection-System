<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\WorkerAssignment;

class WorkerAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $assignments = [
            [
                'collection_date' => 'Nov 15, 2023',
                'area_route' => 'Area 1-Zone A',
                'assigned_workers' => 'Maria Santos, Juan Cruz',
                'assignment_details' => 'Morning Shift',
                'status' => 'Active',
            ],
            [
                'collection_date' => 'Nov 15, 2023',
                'area_route' => 'Area 2-Zone B',
                'assigned_workers' => 'Carlos Rivera, Fatima',
                'assignment_details' => 'Morning Shift',
                'status' => 'Active',
            ],
            [
                'collection_date' => 'Nov 16, 2023',
                'area_route' => 'Area 1-Zone A',
                'assigned_workers' => 'Maria Santos',
                'assignment_details' => 'Afternoon Shift',
                'status' => 'Completed',
            ],
            [
                'collection_date' => 'Nov 16, 2023',
                'area_route' => 'Area 2-Zone B',
                'assigned_workers' => 'Carlos Rivera',
                'assignment_details' => 'Afternoon Shift',
                'status' => 'Pending',
            ],
            [
                'collection_date' => 'Nov 16, 2023',
                'area_route' => 'Area 2-Zone B',
                'assigned_workers' => 'Carlos Rivera',
                'assignment_details' => 'Afternoon Shift',
                'status' => 'Pending',
            ],
        ];

        foreach ($assignments as $assignment) {
            WorkerAssignment::create($assignment);
        }
    }
}