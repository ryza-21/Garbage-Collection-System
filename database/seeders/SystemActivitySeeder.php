<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\SystemActivity;

class SystemActivitySeeder extends Seeder
{
    public function run(): void
    {
        $activities = [
            [
                'activity_type' => 'Collection Delay',
                'message' => 'Truck 3 reported delay in Area 2-Zone B',
                'occurred_at' => now()->subMinutes(2),
            ],
            [
                'activity_type' => 'Worker Assignment',
                'message' => 'Personnel shift change successfully logged',
                'occurred_at' => now()->subMinutes(15),
            ],
            [
                'activity_type' => 'Collection Completed',
                'message' => 'Route 05 completed ahead of schedule',
                'occurred_at' => now()->subHour(),
            ],
            [
                'activity_type' => 'System Alert',
                'message' => 'Critical fuel warning resolved for truck #9',
                'occurred_at' => now()->subHours(2),
            ],
        ];

        foreach ($activities as $activity) {
    SystemActivity::updateOrCreate(
        ['message' => $activity['message']],
        $activity
    );
}
    }
}