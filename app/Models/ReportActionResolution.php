<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ReportActionResolution extends Model
{
  protected $fillable = [
    'report_id',
    'problem',
    'zone',
    'report_date',
    'action_taken',
    'action_details',
    'after_photo',
    'action_date',
    'final_status',
    'resolution_details',
];
    protected $casts = [
        'report_date' => 'date',
        'action_date' => 'date',
    ];
}