<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CollectionMonitoring extends Model
{
   protected $fillable = [
    'worker_assignment_id',
    'activity_id',
    'area_route',
    'assigned_worker',
    'collection_date',
    'assignment_details',
    'collection_status',
    'collection_outcome',
    'remarks',
];

protected function casts(): array
{
    return [
        'collection_date' => 'date',
    ];
}
}