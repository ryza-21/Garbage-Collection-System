<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollectionProblemReport extends Model
{
   
    protected $fillable = [
        'report_id',
        'user_id',
        'report_date',
        'expected_date',
        'resident',
        'area',
        'type',
        'status',
        'notes',
        'admin_remarks',
        'follow_up',
        'resolution_date',
        'photo',
        'latitude',
'longitude',
'location_accuracy',
    ];

    protected $casts = [
        'report_date' => 'date',
        'expected_date' => 'date',
        'resolution_date' => 'date',
    ];
}