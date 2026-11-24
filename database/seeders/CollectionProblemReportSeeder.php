<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\CollectionProblemReport;

class CollectionProblemReportSeeder extends Seeder
{
    public function run(): void
    {
        $reports = [
          [
    'report_id' => 'R-001',
    'report_date' => '2026-09-18',
    'resident' => 'xyra feche',
    'area' => 'Zone 1-Route A',
    'type' => 'Uncollected Waste',
    'status' => 'New',
    'notes' => 'Waste was left behind near Block 4 intersection.',
],
            [
                'report_id' => 'R-002',
                'report_date' => '2026-09-18',
                'resident' => 'Maria Santos',
                'area' => 'Zone 2-Route B',
                'type' => 'Spillage',
                'status' => 'Under Review',
                'notes' => 'Waste bag ruptured during the collection process.',
            ],
            [
                'report_id' => 'R-003',
                'report_date' => '2026-09-17',
                'resident' => 'Samuel Lee',
                'area' => 'Zone 3-Route C',
                'type' => 'Other',
                'status' => 'Resolved',
                'notes' => 'Bins were placed outside late and cleared on a second pass.',
            ],
        ];

        foreach ($reports as $report) {
            CollectionProblemReport::updateOrCreate(
                ['report_id' => $report['report_id']],
                $report
            );
        }
    }
}