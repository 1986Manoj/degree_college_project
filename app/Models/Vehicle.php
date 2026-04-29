<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vehicle_no',
        'vehicle_type',
        'vehicle_owner',
        'seat_capacity',
        'driver',
        'conductor',
        'remark',
        'route'
    ];

    protected $dates = ['deleted_at'];
}
