<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Student20242025 extends Model
{
    use SoftDeletes;
    protected $table = 'students_2024_2025';
    protected $fillable = [
        'pic',
        'roll_no',
         'class_roll_no',
        'admission_date',
        'reg_id',
        'first_name',
        'last_name',
        'middle_name',
        'gender',
        'category',
        'dob',
        'religion',
        'group',
        'blood_group',
        'adhar_no',
        'pen_no',
        'address',
        'district',
        'state',
        'email',
        'guar_name',
        'guar_contact',
        'guar_email',
        'father_name',
        'father_contact',
        'father_email',
        'mother_name',
        'class',
        'section',
        'side',
        'medium',
        'transport',
        'transport_pick_location',
        'route',
        'nationality',
        'active_status',
        'session',
        'student_full_name',
        'house_group',
        'prev_school',
        'prev_school_class',
        'tc',
        'pin_code',
        'father_adhar_no',
        'u_dise_no',
        'transport_start_date',
        'board',
        'alloted_vehicle',
        'previous_class_obtained_number',
        'previous_class_maximum_number',
        'previous_class_percentage',
        'father_occupation',
        'submit_documents',
        'mother_aadhar_no',
        'transport_active_months',
        'subjects_group',
        'registration_type',
        'sr_no',
        'apaar_id',
        'previous_session_fees_balance',
        'current_session_fees_balance',
        'is_pramoted',
        'pramoted_date',
        'pramoted_by',
        'pramoted_from_class',
        'pramoted_to_class',
        'pramoted_from_section',
        'pramoted_to_section',
        'previous_session_active_transport_months',
        'previous_session_bal_fees_remark'
    ];

    protected $dates = ['deleted_at'];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class', 'class_slug');
    }
       public function prevSchoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'prev_school_class', 'class_slug');
    }

    public function stopage()
    {
        return $this->hasOne(Stopage::class, 'route', 'route')
                    ->where('stopage_name', $this->transport_pick_location);
    }
    
        public function vehicle()
    {
        return $this->hasOne(Vehicle::class, 'vehicle_no', 'alloted_vehicle')
            ->where('vehicle_no', $this->alloted_vehicle);
    }


    public function feesReceipts()
    {
        return $this->hasMany(SubmitFeesReceipt::class, 'roll_no', 'roll_no')
            ->where('session', getCurrentSession()); // Assuming 'session' is the field in SubmitFeesReceipt
    }
    
    
      // Define the accessor for full_name
      public function getFullNameAttribute()
      {
          // Combine first, middle, and last name
          return $this->first_name . ' ' . ($this->middle_name ? $this->middle_name . ' ' : '') . $this->last_name;
      }
}
