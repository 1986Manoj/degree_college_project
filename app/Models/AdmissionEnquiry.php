<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionEnquiry extends Model
{
    use HasFactory;

    // Specify the table associated with the model
    protected $table = 'addmission_enquiry';

    // Define the fillable attributes
    protected $fillable = [
        'father_name',
        'mother_name',
        'contact_no',
        'email',
        'relationship_with_student',
        'student_name',
        'current_class',
        'enquiry_for_class',
        'current_school',
        'enquiry_status',
        'how_to_know_about_us',
        'address',
        'created_by',
        'session',
        'enquiry_status_date'
    ];

    // Optionally, you can define any relationships or other model methods here
}
