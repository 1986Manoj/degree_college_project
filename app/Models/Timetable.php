<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    use HasFactory;

    // Define the table associated with the model (in case it's not the plural of the model name)
    protected $table = 'timetable';

    // Define the fillable fields to allow mass assignment
    protected $fillable = [
        'period',
        'day',
        'class',
        'section',
        'subject',
        'staff_id',
        'start_time',
        'end_time',
        'add_by',
        'is_break'
    ];

    /**
     * Define the relationship with the User who added the record.
     * Assuming the `add_by` field references the `id` in the `users` table.
     */
    public function addedBy()
    {
        return $this->belongsTo(User::class, 'add_by');
    }

    /**
     * Define the relationship with the Staff model (if you have a Staff or Teacher model).
     * Assuming the `staff_id` references the ID in the `staff` or `teachers` table.
     */
    public function teacher()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    public function teacherDetail()
    {
        return $this->belongsTo(Staff::class, 'staff_id','staff_id');
    }

    public function subjectDetail()
    {
        return $this->belongsTo(Subject::class, 'subject', 'slug');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class','class_slug');
    }

    /**
     * Define any other necessary relationships here, depending on your application's structure.
     */
}
