<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExamSyllabusChapter extends Model
{
    use HasFactory;

    protected $table = 'exam_syllabus_chapters';

    protected $fillable = [
        'exam_syllabus_id',
        'chapter_id',
        'description',
        'session'
    ];

    /**
     * Yeh chapter kis main syllabus se juda hai.
     */
    public function examSyllabus()
    {
        return $this->belongsTo(ExamSyllabus::class, 'exam_syllabus_id');
    }
    // Inside App\Models\ExamSyllabusChapter.php

    public function chapterDetail()
    {
        // chapter_id is the foreign key in 'exam_syllabus_chapters'
        // pointing to 'id' in 'subject_chapters'
        return $this->belongsTo(SubjectChapter::class, 'chapter_id', 'id');
    }

    // /**
    //  * Agar aapke paas Course Syllabus ki chapters table hai, 
    //  * toh aap uska relationship bhi yahan add kar sakte hain.
    //  */
    // public function chapterDetails()
    // {
    //     // Maan lijiye aapki course chapters table ka model 'CourseChapter' hai
    //     return $this->belongsTo(CourseChapter::class, 'chapter_id');
    // }
}