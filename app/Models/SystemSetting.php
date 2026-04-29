<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    use HasFactory;
    protected $table = 'system_settings';

    protected $fillable = [
        'current_session',
        'current_selected_session',
        'current_year',
        'current_session_start_date',
        'current_session_end_date'
    ];
}
