<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class School extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'logo',
        'slogan_logo',
        'manager_sign',
        'principal_sign',
        'school_status',
        'school_name',
        'short_name',
        'slug',
        'address',
        'registration_no',
        'city',
        'state',
        'zip',
        'email',
        'mobile_no',
        'fax_no',
        'school_class_limit',
        'student_module',
        'staff_module',
        'fees_module',
        'inventory_module',
        'transport_module',
        'attendance_module',
        'exam_module',
        'hostel_module',
        'library_module',
        'contact1_name',
        'contact2_name',
        'contact1_job_title',
        'contact2_job_title',
        'contact1_phone',
        'contact2_phone',
        'contact1_email',
        'contact2_email',
        'contact1_password',
        'contact2_password',
        'biomatric_device_id',
        'primary_school_name',
        'primary_classes',
        'primary_school_short_name',
        'senior_school_name',
        'senior_classes',
        'senior_school_short_name',
        'is_school_have_primary_senior_names',
        'primary_school_logo',
        'senior_school_logo',
        'school_code',
        'lati',
        'longi'
    ];

    protected $dates = ['deleted_at'];
}
