<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\ReportActionResolution;

class ReportActionResolutionSeeder extends Seeder
{
    public function run(): void
    {
        $actions = [
            [
                'report_id' => 'R-001',
                'problem' => 'Collection not completed',
                'zone' => 'Zone 1–Route A',
                'report_date' => '2026-09-18',
                'action_taken' => 'Collection team instructed to return',
                'action_details' => 'The assigned collection team was instructed about the uncollected area.',
                'action_date' => '2026-09-18',
                'final_status' => 'Resolved',
                'resolution_details' => 'Remaining waste was collected from the area.',
            ],
            [
                'report_id' => 'R-002',
                'problem' => 'Partial collection',
                'zone' => 'Zone 2–Route B',
                'report_date' => '2026-09-18',
                'action_taken' => 'Remaining waste included in next collection',
                'action_details' => 'The collection team was informed about the remaining waste.',
                'action_date' => '2026-09-18',
                'final_status' => 'Resolved',
                'resolution_details' => 'The remaining waste was scheduled for the next collection.',
            ],
            [
                'report_id' => 'R-003',
                'problem' => 'Collection delayed',
                'zone' => 'Zone 3–Route C',
                'report_date' => '2026-09-17',
                'action_taken' => 'Collection personnel informed',
                'action_details' => 'The assigned collection personnel were informed about the delay.',
                'action_date' => '2026-09-18',
                'final_status' => 'Action Taken',
                'resolution_details' => 'The collection personnel were notified and instructed to continue the collection.',
            ],
        ];

        foreach ($actions as $action) {
            ReportActionResolution::updateOrCreate(
                ['report_id' => $action['report_id']],
                $action
            );
        }
    }
}