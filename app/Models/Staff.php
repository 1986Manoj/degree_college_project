<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'pic',
        'staff_id',
        'joining_date',
        'first_name',
        'middle_name',
        'last_name',
        'full_name',
        'father_name',
        'gender',
        'category',
        'dob',
        'religion',
        'nationality',
        'adhar_no',
        'address',
        'district',
        'state',
        'contact_no',
        'email',
        'post',
        'high_school_year',
        'high_school_board',
        'high_school_per',
        'inter_year',
        'inter_board',
        'inter_per',
        'ug_year',
        'ug_university',
        'ug_per',
        'pg_year',
        'pg_university',
        'pg_per',
        'extra_qualification',
        'experience', // Updated field as number
        'salary',
        'active_status',
        'bank_name',
        'bank_branch_name',
        'bank_account_no',
        'bank_branch_ifsc_code',
        'staff_pay_roll_type',
        'epfo_account_no',
        'bloodGroup',
        'expertInSubjects',
        'lastQualification',
        'pan_no',
        'mother_name',
        'biomatric_id',
        'class_teacher_of',
        'section',
        'can_access_app',
        'can_edit_student'
    ];

    // Your other model code here
        // Accessor for full_name attribute
        public function getFullNameAttribute()
        {
            $middleName = $this->middle_name ? $this->middle_name . ' ' : ''; // Check if middle_name is not null
            return $this->first_name . ' ' . $middleName . $this->last_name;
        }
        
     public function attendances()
    {
        return $this->hasMany(EmpAttendance::class, 'empid', 'staff_id');
    }
    
        // Relationship with User model
    public function user()
    {
        return $this->hasOne(User::class, 'staff_id', 'staff_id');
    }
    
    // Staff.php Model ke andar
public function appPermissions()
{
    // 1. Menu::class -> Aapka model
    // 2. 'app_permission_staff' -> Pivot table ka naam
    // 3. 'staff_id' -> Staff ki ID pivot table mein
    // 4. 'app_permission_id' -> Menu ki ID pivot table mein
    return $this->belongsToMany(
        \App\Models\Menu::class, 
        'app_permission_staff', 
        'staff_id', 
        'app_permission_id'
    );
}
}
