<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportStudentAttendance extends Model
{
    use HasFactory;
    protected $table = 'transport_student_attendance';
    protected $fillable = [
        'roll_no', 'attendance_status',
        'name','class','section','session'
    ];
}
