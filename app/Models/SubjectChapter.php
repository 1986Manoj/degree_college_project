<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectChapter extends Model
{
    // 1. Add this to tell Laravel to include these fields in the JSON response
    protected $appends = ['checked_count', 'pending_count'];

    protected $fillable = [
        'course_detail_id', 
        'chapter_no', 
        'chapter_name', 
        'created_by', 
        'updated_by',
        'session',
        'planned_start_date', 
        'planned_end_date', 
        'actual_completion_date', 
        'status', 
        'completion', 
        'delayed_reason', 
        'copy_checked'
    ];

    protected $casts = [
        'planned_start_date' => 'date',
        'planned_end_date' => 'date',
        'actual_completion_date' => 'date',
        'completion' => 'integer',
    ];

    // 2. Define the relationship with the Copy Check table
    public function copyChecks()
    {
        return $this->hasMany(StudentCopyCheck::class, 'chapter_id');
    }

    // 3. Logic to calculate Checked Count
    public function getCheckedCountAttribute()
    {
        return $this->copyChecks()->where('copy_status', 'YES')->count();
    }

    // 4. Logic to calculate Pending Count
    public function getPendingCountAttribute()
    {
        return $this->copyChecks()->where('copy_status', 'NO')->count();
    }

    public function courseDetail()
    {
        return $this->belongsTo(ClassSubjectCourseDetail::class, 'course_detail_id');
    }
}