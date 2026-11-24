<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class WorkerAssignment extends Model
{
    protected $fillable = [
        'collection_date',
        'area_route',
        'assigned_workers',
        'assignment_details',
        'status',
    ];
}