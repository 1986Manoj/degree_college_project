<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiometricAttendance extends Model
{
    protected $table = 'biomatric_attendance';

    protected $fillable = [
        'empid',
        'name',
        'time',
        'verify_mode',
        'inout',
        'event',
        'note',
        'add_by',
    ];

    protected $dates = ['time', 'created_at', 'updated_at'];


}
