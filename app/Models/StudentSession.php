<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'roll_no',
        'class_roll_no',
        'student_full_name',
        'class',
        'section',
        'medium',
        'stream',
        'side',
        'session',
        'obtained_marks',
        'maximum_marks',
        'percentage',
        'promotion_status',
        'promotion_date',
        'total_balance_fees',
        'total_balance_transport_fees',
    ];

    protected $casts = [
        'promotion_date' => 'date',
    ];
}
