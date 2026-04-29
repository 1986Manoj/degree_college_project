<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyAttendanceSummary extends Model
{
    use HasFactory;

    // Table name specify karein agar wo model name ke plural se alag hai
    protected $table = 'daily_attendance_summary';

    protected $fillable = [
        'staff_id',
        'staff_name',
        'attendance_date',
        'first_in',
        'last_out',
        'status',
        'leave_id',
        'add_by',
        'remarks',
        'is_approved_leave',
        'session'
    ];

    // Date and Time fields ko automatic format karne ke liye
    protected $casts = [
        'attendance_date' => 'date',
        'first_in' => 'datetime:H:i:s',
        'last_out' => 'datetime:H:i:s',
    ];

    /**
     * Relationship with Staff Model
     */
    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');
    }

    /**
     * Helper logic: Check if person was late
     */
    // public function isLate()
    // {
    //     return $this->status === 'LATE';
    // }

    // /**
    //  * Helper logic: Get Status Color (Frontend ke liye useful hai)
    //  */
    // public function getStatusColorAttribute()
    // {
    //     return match($this->status) {
    //         "PRESENT"       => "success",
    //         'ABSENT'        => 'danger',
    //         'HALF_DAY'      => 'warning',
    //         'LATE'          => 'info',
    //         'LEAVE'         => 'secondary',
    //         'HOLIDAY', 'SUNDAY' => 'dark',
    //         default         => 'light',
    //     };
    // }
}