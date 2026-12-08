<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barangay extends Model
{
    protected $fillable = [
        'psgc_code',
        'barangay_name',
        'status',
    ];

    public function workerAssignments(): HasMany
    {
        return $this->hasMany(WorkerAssignment::class);
    }
}