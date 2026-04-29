<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassSubjectAllotment extends Model
{
    use HasFactory;

    // The table associated with the model
    protected $table = 'class_subject_allotments';

    // The attributes that are mass assignable
    protected $fillable = [
        'name',
        'description',
        'slug',
        'classes',
        'section',
        'stream',
        'subjects',
        'created_by',
        'session',
        'no_of_subjects'
    ];

    // If you are storing 'classes' and 'subjects' as JSON, cast them as arrays
    // protected $casts = [
    //     'classes' => 'array',
    //     'subjects' => 'array',
    // ];

    /**
     * Relationship to the User model (assuming the creator is a user)
     *
     * This assumes there is a User model and the `created_by` is a foreign key that references the users table.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
