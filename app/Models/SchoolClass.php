<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SchoolClass extends Model
{
    protected $fillable = ['course_id', 'stream', 'semester', 'year', 'class_name', 'class_code','active_status'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function stream(): BelongsTo
    {
        return $this->belongsTo(CourseStream::class, 'stream_id');
    }

    /**
     * Relationship: Ek class (e.g. B.Sc Sem 1 Maths) mein bahut saare subjects hote hain.
     * class_subjects table yahan pivot table ka kaam karegi.
     */
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'class_subjects', 'class_id', 'subject_id')
                    ->withPivot('is_compulsory') // Ye column Pivot table se data lane ke liye hai
                    ->withTimestamps();
    }
}
