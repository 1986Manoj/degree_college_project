<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubjectCourse extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'subject_courses';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'session',
        'class',
        'subject',
        'book_name',
        'chapter_no',
        'chapter',
        'target_date',
        'completion_date',
        'copy_check_status',
        'activity',
        'principal_remark',
        'exam_syllabus',
        'teacher_remark',
        'created_by',
        'updated_by',
        'copy_check_date'
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array<string>
     */
    protected $dates = [
        'target_date',
        'completion_date',
        'copy_check_date',
    ];

        /**
     * Accessor to get target_date in dd/mm/yyyy format.
     *
     * @param  mixed  $value
     * @return string|null
     */
    public function getTargetDateAttribute($value)
    {
        return $value ? \Carbon\Carbon::parse($value)->format('d/m/Y') : null;
    }
    
    /**
     * Accessor to get completion_date in dd/mm/yyyy format.
     *
     * @param  mixed  $value
     * @return string|null
     */
    public function getCompletionDateAttribute($value)
    {
        return $value ? \Carbon\Carbon::parse($value)->format('d/m/Y') : null;
    }
    
    /**
     * Accessor to get copy_check_date in dd/mm/yyyy format.
     *
     * @param  mixed  $value
     * @return string|null
     */
    public function getCopyCheckDateAttribute($value)
    {
        return $value ? \Carbon\Carbon::parse($value)->format('d/m/Y') : null;
    }
    
   
}
