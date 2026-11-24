<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CollectionArea extends Model
{
    protected $fillable = [
        'zone_name',
        'route_description',
        'collection_day',
        'frequency',
        'status',
    ];
}
