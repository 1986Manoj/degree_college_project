<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'exams';
    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = [
        'exam_type', 'exam_name', 'exam_slug', 'status',
        'start_date', 'end_date', 'for_classes', 'section',
        'medium', 'stream', 'side', 'board',
        'theory_exam_name', 'practical_exam_name', 'session',
        'created_by', 'shift1_start_time', 'shift1_end_time',
        'shift2_start_time', 'shift2_end_time', 'total_marks'
    ];

    // This ensures class_names is included in JSON/Array responses
    protected $appends = ['class_names'];

    public $timestamps = true;

    /**
     * Accessor to get Class Names from the for_classes slugs
     */
    public function getClassNamesAttribute()
    {
        if (!$this->for_classes) {
            return 'N/A';
        }

        // Convert "slug1,slug2" into ['slug1', 'slug2']
        $slugs = explode(',', $this->for_classes);

        // Fetch names from SchoolClass model based on slugs
        $classNames = SchoolClass::whereIn('class_slug', $slugs)
            ->pluck('class_name')
            ->toArray();

        // Return as comma separated string: "Nursery, KG"
        return implode(', ', $classNames);
    }

    public function subjects()
    {
        return $this->hasMany(ExamSubjectSetting::class, 'exam_id');
    }
}