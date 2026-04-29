<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseStream extends Model
{
    protected $fillable = ['course_id', 'stream_name'];

    // Stream kis Course se linked hai
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    // Ek Stream (e.g., Maths) ke multiple Semesters/Classes honge
    public function schoolClasses()
    {
        return $this->hasMany(SchoolClass::class, 'stream_id');
    }
}
?>
