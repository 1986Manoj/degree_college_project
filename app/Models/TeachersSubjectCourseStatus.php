<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeachersSubjectCourseStatus extends Model
{
    use HasFactory;

    // Specify the table name (optional if following naming convention)
    protected $table = 'teachers_subject_course_status';

    // Specify the columns that can be mass-assigned
    protected $fillable = [
        'staff_id',
        'staff_name',
        'class',
        'section',
        'subject',
        'unit_or_chapter_no',
        'chapter_name',
        'no_of_chapter_or_unit',
        'description',
        'created_at',
        'updated_at',
        'created_by',
    ];
}
