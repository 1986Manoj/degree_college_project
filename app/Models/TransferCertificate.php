<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransferCertificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'roll_no',
        'aadhar_no',
        'pen_no',
        'apaar_id',
        'sr_no',
        'udies_no',
        'pupil_name',
        'father_name',
        'mother_name',
        'nationality',
        'religion',
        'category',
        'dob',
        'dob_in_words',
        'last_class_result',
        'subjects',
        'last_class',
        'last_school_board',
        'is_promoted_to_next_class',
        'have_concession',
        'is_ncc_scout_guide',
        'last_date',
        'reason_leaving',
        'total_working_days',
        'present_days',
        'general_conduct',
        'remarks',
        'issue_date',
        'issue_by'
    ];
}