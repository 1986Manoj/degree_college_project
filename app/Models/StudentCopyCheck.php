<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentCopyCheck extends Model
{
    use HasFactory;

    /**
     * Table name associated with the model.
     * @var string
     */
    protected $table = 'student_copy_checks';

    /**
     * The attributes that are mass assignable.
     * @var array
     */
    protected $fillable = [
        'student_id',
        'chapter_id',
        'roll_no',
        'copy_status',
        'writing_rating',
        'grammar_rating',
        'neatness_rating',
        'updated_by'
    ];

    /**
     * Relationships (Optional but recommended)
     */

    // Student ke saath relation
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    // Chapter ke saath relation
    public function chapter()
    {
        return $this->belongsTo(Chapter::class, 'chapter_id');
    }

    // Staff (Teacher) jisne update kiya
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}