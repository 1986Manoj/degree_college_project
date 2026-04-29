<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassSubjectCourseDetail extends Model
{
    protected $fillable = [
        'staff_id', 'class_slug', 'section', 'stream', 'side', 
        'medium', 'subject_slug', 'subject_part', 'book_name', 
        'subject_alias', 'created_by', 'updated_by','session'
    ];

    public function chapters()
    {
        return $this->hasMany(SubjectChapter::class, 'course_detail_id');
    }
}
?>