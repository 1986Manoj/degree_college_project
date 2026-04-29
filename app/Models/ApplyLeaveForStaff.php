<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplyLeaveForStaff extends Model
{
    use HasFactory;

    protected $table = 'apply_leave_for_staff';
    // Ensure the model uses timestamps
    public $timestamps = true;
    // Define the format for the dates
    protected $dateFormat = 'Y-m-d H:i:s'; // or your preferred format

    protected $fillable = [
        'staff_id',
        'staff_full_name',
        'leave_type',
        'reason',
        'description',
        'from_date',
        'to_date',
        'from_time',
        'to_time',
        'approved_by_principal_status',
        'principal_approved_date',
        'principal_note',
        'approved_by_admin',
        'admin_approved_date',
        'admin_note',
        'session'
    ];

    // protected $casts = [
    //     'from_date' => 'date',
    //     'to_date' => 'date',
    //     'principal_approved_date' => 'date',
    //     'admin_approved_date' => 'date',
    // ];
}
