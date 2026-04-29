<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassSubjectAllocation extends Model
{
    use HasFactory;

    protected $table = 'class_subject_allocations';

    protected $fillable = [
        'class_slug',
        'group_slug',   // Ye column migration mein tha aur yahan hona zaroori hai
        'subject_slug',
        'subject_name',
        'medium',
        'stream',
        'side',
        'sort_order',
        'group_order'
    ];

    // Relationship with Subject (for subject names)
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_slug', 'slug');
    }

    // Relationship with the Main Group Subject
    public function groupHeader()
    {
        return $this->belongsTo(Subject::class, 'group_slug', 'slug');
    }
}