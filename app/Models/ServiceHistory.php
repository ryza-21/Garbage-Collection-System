<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ServiceHistory extends Model
{
    protected $fillable = [
        'record_type',
        'summary',
        'related_id',
        'recorded_at',
        'activity_date',
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
        'activity_date' => 'date',
    ];
}