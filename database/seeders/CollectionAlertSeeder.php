<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\CollectionAlert;

class CollectionAlertSeeder extends Seeder
{
    public function run(): void
    {
        $alerts = [
            [
                'id' => 1,
                'sent_at' => '2026-01-15 08:30:00',
                'area' => 'Zone 1-Route A',
                'type' => 'Approaching',
                'message' => 'Collection team is approaching...',
                'status' => 'delivered',
                'sent_by' => 'Admin',
            ],
            [
                'id' => 2,
                'sent_at' => '2026-01-15 09:15:00',
                'area' => 'Zone 2-Route B',
                'type' => 'Ongoing',
                'message' => 'Collection is now underway...',
                'status' => 'delivered',
                'sent_by' => 'Admin',
            ],
            [
                'id' => 3,
                'sent_at' => '2026-01-15 10:00:00',
                'area' => 'Zone 3-Route C',
                'type' => 'Completed',
                'message' => 'Collection is successfully completed...',
                'status' => 'delivered',
                'sent_by' => 'Admin',
            ],
            [
                'id' => 4,
                'sent_at' => '2026-01-15 10:00:00',
                'area' => 'Zone 3-Route C',
                'type' => 'Delayed',
                'message' => 'Collection delayed due to truck issue...',
                'status' => 'delivered',
                'sent_by' => 'Admin',
            ],
        ];

        foreach ($alerts as $alert) {
            CollectionAlert::updateOrCreate(
                ['id' => $alert['id']],
                $alert
            );
        }
    }
}
