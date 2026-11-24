<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollectionRoute extends Model
{
  protected $fillable = [
    'record_key',
    'area',
    'route_number',
    'status',
    'progress',
    'team',
];

    protected $casts = [
        'progress' => 'integer',
    ];
}