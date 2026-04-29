<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Subject extends Model
{
    protected $fillable = [
        'subject_name',
        'subject_code',
        'subject_type',
        'stream',
        'has_practical',
        'credit_hours',
        'active_status'
    ];

    /**
     * Relationship: Ek subject kai classes se linked ho sakta hai.
     */
    public function schoolClasses(): BelongsToMany
    {
        return $this->belongsToMany(SchoolClass::class, 'class_subjects', 'subject_id', 'class_id')
                    ->withPivot('is_compulsory'); // Pivot table ka extra column access karne ke liye
    }
}
