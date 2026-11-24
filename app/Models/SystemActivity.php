<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SystemActivity extends Model
{
    protected $fillable = [
        'message',
        'activity_type',
        'occurred_at',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
    ];
}