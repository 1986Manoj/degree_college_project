<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolCalendar extends Model
{
    protected $fillable = [
        'session', 'title', 'holiday_for', 'class_slugs', 
        'start_date', 'end_date', 'description', 'add_by'
    ];

    // Ye line array ko JSON mein aur JSON ko array mein auto-convert karegi
    protected $casts = [
        'class_slugs' => 'array',
    ];
}