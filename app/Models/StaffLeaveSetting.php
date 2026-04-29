<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class StaffLeaveSetting extends Model
{
    protected $table = 'staff_leave_setting';
    use HasFactory;
    protected $fillable = [
        'session',
        'allowed_full_day_per_month_leave',
        'allowed_half_day_per_month_leave',
        'allowed_considerable_leave',
        'add_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'add_by');
    }
}