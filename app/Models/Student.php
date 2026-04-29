<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'pic',
        'session',
        'current_session',
        'roll_no',
        'admission_date',
        'course',
        'class',
        'subjects_group',
        'other_subjects_group',
        'student_full_name',
        'gender',
        'dob',
        'category',
        'religion',
        'caste',
        'nationality',
        'blood_group',
        'marital_status',
        'adhar_no',
        'u_dise_no',
        'pen_no',
        'sr_no',
        'apaar_id',
        'father_name',
        'mother_name',
        'parents_income',
        'address',
        'district',
        'state',
        'pin_code',
        'contact_no',
        'whatsapp_no',
        'local_guardian_name',
        'relation',
        'local_address',
        'local_guardian_contact',
        'last_school_name',
        'leaved_time',
        'group',
        'group_certificate',
        'student_education'
    ];

    protected $casts = [
        'admission_date' => 'date',
        'dob' => 'date',
        'leaved_time' => 'date',
        'subjects_group' => 'array',
        'other_subjects_group' => 'array',
        'student_education' => 'array',
    ];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class', 'id');
    }

    public function courseDetail()
    {
        return $this->belongsTo(Course::class, 'course', 'id');
    }

       public function feesReceipts()
    {
        return $this->hasMany(SubmitFeesReceipt::class, 'roll_no', 'roll_no')
            ->where('session', getCurrentSession()); // Assuming 'session' is the field in SubmitFeesReceipt
    }
}
