<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentMarksheet extends Model
{
    use HasFactory;

    // Table name (optional if table name is the plural form of the model name)
    protected $table = 'student_marksheet';

    // Primary key (optional if it's 'id')
    protected $primaryKey = 'id';

    // Fillable properties for mass assignment
    protected $fillable = [
        'roll_no',
        'name',
        'father_name',
        'class',
        'section',
        'mother_name',
        'dob',
        'address',
        'pic',
        'attendance',
        'remark',
        'session',
    ];

    // Casts for date attributes
    protected $casts = [
        'dob' => 'date',
    ];
}
