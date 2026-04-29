<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExamSyllabus extends Model
{
    use HasFactory;

    // Laravel default pluralization (Syllabi) ko override karne ke liye
    protected $table = 'exam_syllabuses';

    protected $fillable = [
        'staff_id',
        'exam_slug',
        'class_slug',
        'section',
        'stream',
        'side',
        'medium',
        'subject_slug',
        'subject_part',
        'session',
        'extra_syllabus_points'
    ];

    /**
     * Ek Exam Syllabus ke andar bahut saare chapters ho sakte hain.
     */
    public function chapters()
    {
        return $this->hasMany(ExamSyllabusChapter::class, 'exam_syllabus_id');
    }
}
