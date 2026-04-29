<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamMark extends Model
{
    use HasFactory;

    // Table name (optional if table name is the plural form of the model name)
    protected $table = 'exam_marks';

    // Primary key (optional if it's 'id')
    protected $primaryKey = 'id';

    // Fillable properties for mass assignment
    protected $fillable = [
        'roll_no',
        'class',
        'section',
        'exam_id',
        'exam_slug',
        'subject_slug',
        'subject_name',
        'theory_max_marks',
        'theory_obtain_marks',
        'practical_max_marks',
        'practical_obtain_marks',
        'created_by',
        'updated_by',
        'session',
        'grade',
        'remarks',
         'is_absent'
    ];
    
     // ⭐ AUTO-CONVERT NULL → 0
    public function getTheoryMaxMarksAttribute($value)
    {
        return $value ?? 0;
    }

    public function getTheoryObtainMarksAttribute($value)
    {
        return $value ?? 0;
    }

    public function getPracticalMaxMarksAttribute($value)
    {
        return $value ?? 0;
    }

    public function getPracticalObtainMarksAttribute($value)
    {
        return $value ?? 0;
    }
    // ✅ Relation to Student by roll_no
    public function student()
    {
        return $this->belongsTo(Student::class, 'roll_no', 'roll_no');
    }
    
     public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id', 'id');
    }
}
