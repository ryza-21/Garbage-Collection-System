<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CollectionAlert extends Model
{
    protected $fillable = [
        'sent_at',
        'area',
        'type',
        'message',
        'status',
        'sent_by',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];
}
