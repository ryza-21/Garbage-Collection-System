<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkerAssignment extends Model
{
     protected $fillable = [
        'collection_date',
        'area_route',
        'assigned_workers',
        'assignment_details',
        'status',
        'barangay_id',
        'purok_id',
        'collection_frequency',
    ];

    protected function casts(): array
    {
        return [
            'collection_date' => 'date',
        ];
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(Barangay::class);
    }
}