<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamSubjectSetting extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'exam_subject_setting';

    protected $fillable = [
        'exam_id', 'exam_slug', 'subject_id', 'practical_max_marks',
        'theory_max_marks', 'practical_exam_status', 'start_time',
        'end_time', 'exam_date', 'subject_sequance', 'created_by',
        'session', 'is_grading', 'shift', 'exam_day'
    ];

    // This allows you to see subject_name automatically when converting to JSON
    protected $appends = ['subject_name', 'subject_slug'];

    /**
     * Relationship to Subject
     * subject_id stores the SLUG, and Subject table uses SLUG as its key
     */
    public function subject()
    {
        // Change 'slug' to 'subject_slug' if that is the actual primary key in your subjects table
        return $this->belongsTo(Subject::class, 'subject_id', 'slug');
    }

    /**
     * Accessor for Subject Name
     */
    public function getSubjectNameAttribute()
    {
        return $this->subject ? $this->subject->subject_name : null;
    }

    /**
     * Accessor for Subject Slug (just an alias for subject_id)
     */
    public function getSubjectSlugAttribute()
    {
        return $this->subject_id;
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
