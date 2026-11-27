<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AdminNotificationState extends Model
{
    protected $table = 'admin_notification_states';

    protected $fillable = [
        'user_id',
        'collection_problem_report_id',
        'read_at',
        'cleared_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'cleared_at' => 'datetime',
        ];
    }
}
