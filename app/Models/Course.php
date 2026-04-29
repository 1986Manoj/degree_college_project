<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['course_name','years','semesters', 'course_short', 'course_type', 'has_streams','active_status'];

    // Ek Course ki bahut saari Streams ho sakti hain
    public function streams()
    {
        return $this->hasMany(CourseStream::class, 'course_id');
    }

    // Direct Classes check karne ke liye (B.A./B.Com jahan stream NULL hai)
    public function schoolClasses()
    {
        return $this->hasMany(SchoolClass::class, 'course_id');
    }
}

?>
