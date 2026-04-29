<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ClassSubject extends Pivot
{
    protected $table = 'class_subjects';

    // 1. Pivot table mein agar Primary ID 'id' hai, toh ise true rakhein
    public $incrementing = true;

    // 2. created_at aur updated_at ko automatic handle karne ke liye
    public $timestamps = true;

    // 3. Fillable mein wahi columns honge jo aapne INSERT query mein bataye hain
    protected $fillable = [
        'class_id',
        'subject_id',
        'stream',
        'is_active'
    ];

    // Relationships (Taaki $item->subject->subject_name nikal saken)
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
}
