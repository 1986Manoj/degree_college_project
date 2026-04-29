<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssignTeacherForMarksUpload extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'class',
        'section',
        'medium',
        'stream',
        'side',
        'exam_id',
        'exam_name',
        'subject_id',
        'subject_name',
        'teacher_id',
        'teacher_name',
        'status',
    ];
}
