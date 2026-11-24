<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\CollectionMonitoring;

class CollectionMonitoringSeeder extends Seeder
{
    public function run(): void
    {
        $monitoringData = [
            [
                'activity_id' => 'CA-001',
                'area_route' => 'Zone 1-Route A',
                'assigned_worker' => 'Juan Dela Cruz',
                'collection_status' => 'Completed',
                'collection_outcome' => 'Fully Collected',
                'remarks' => 'Completed on schedule',
            ],
            [
                'activity_id' => 'CA-002',
                'area_route' => 'Zone 2-Route B',
                'assigned_worker' => 'Maria Santos',
                'collection_status' => 'In Progress',
                'collection_outcome' => 'Partially Collected',
                'remarks' => 'Route partially blocked',
            ],
            [
                'activity_id' => 'CA-003',
                'area_route' => 'Zone 3-Route C',
                'assigned_worker' => 'Samuel Lee',
                'collection_status' => 'Completed',
                'collection_outcome' => 'Fully Collected',
                'remarks' => 'All bins collected, clean',
            ],
            [
                'activity_id' => 'CA-004',
                'area_route' => 'Zone 1-Route A',
                'assigned_worker' => 'Pedro Gomez',
                'collection_status' => 'Pending',
                'collection_outcome' => 'Not Started',
                'remarks' => 'Awaiting truck dispatch',
            ],
            [
                'activity_id' => 'CA-005',
                'area_route' => 'Zone 2-Route B',
                'assigned_worker' => 'Maria Santos',
                'collection_status' => 'Completed',
                'collection_outcome' => 'Fully Collected',
                'remarks' => 'Second pass complete',
            ],
        ];

        foreach ($monitoringData as $data) {
            CollectionMonitoring::firstOrCreate(
                ['activity_id' => $data['activity_id']],
                $data
            );
        }
    }
}
