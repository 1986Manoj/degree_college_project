<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\EmpAttendance;
class EmpAttendance extends Model
{
    protected $table = 'emp_attendance';

    protected $fillable = [
        'empid',
        'name',
        'time',
        'verify_mode',
        'inout',
        'event',
        'note',
        'add_by',
        'in_time',
        'out_time',
        'status',
        
    ];

    protected $dates = ['time', 'created_at', 'updated_at'];

    // Add any additional model logic or relationships here
    
    public function staff()
    {
        return $this->belongsTo(Staff::class, 'empid', 'staff_id');
    }
    

}
