<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CollectionMonitoring extends Model
{
    protected $fillable = [
        'activity_id',
        'area_route',
        'assigned_worker',
        'collection_status',
        'collection_outcome',
        'remarks',
    ];
}