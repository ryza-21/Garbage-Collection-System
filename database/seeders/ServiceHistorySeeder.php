<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\ServiceHistory;

class ServiceHistorySeeder extends Seeder
{
    public function run(): void
    {
        $serviceHistoryData = [
            [
                'record_type' => 'Collection Activity',
                'summary' => 'Collection Completed - Zone 1-A',
                'related_id' => 'CA-1001',
                'recorded_at' => '2026-09-18 11:30:00',
                'activity_date' => '2026-09-18',
            ],
            [
                'record_type' => 'Worker Assignment',
                'summary' => 'Workers Assigned - Zone 2-B',
                'related_id' => 'WA-205',
                'recorded_at' => '2026-09-18 09:00:00',
                'activity_date' => '2026-09-18',
            ],
            [
                'record_type' => 'Alert Sent',
                'summary' => 'Alert Sent - Zone 3-C (Delayed)',
                'related_id' => 'A-50',
                'recorded_at' => '2026-09-18 08:30:00',
                'activity_date' => '2026-09-18',
            ],
            [
                'record_type' => 'Problem Report',
                'summary' => 'Problem Reported - R-001',
                'related_id' => 'R-001',
                'recorded_at' => '2026-09-18 08:00:00',
                'activity_date' => '2026-09-18',
            ],
            [
                'record_type' => 'Action Taken',
                'summary' => 'Action Taken - R-001',
                'related_id' => 'RES-01',
                'recorded_at' => '2026-09-18 07:30:00',
                'activity_date' => '2026-09-18',
            ],
        ];

        foreach ($serviceHistoryData as $record) {
            ServiceHistory::updateOrCreate(
                [
                    'record_type' => $record['record_type'],
                    'related_id' => $record['related_id'],
                ],
                $record
            );
        }
    }
}