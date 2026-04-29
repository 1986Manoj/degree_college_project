<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeDiscountRequest extends Model
{
    use HasFactory;

    protected $table = 'fee_discount_requests';

    protected $fillable = [
        'roll_no',
        'fees_slug',
        'actual_fees',
        'discount_amount',
        'reason',
        'active_months',
        'admin_approved_status',
        'admin_remark',
        'admin_approved_date',
        'requested_by_staff_id',
        'session'
    ];

    protected $casts = [
        'active_months' => 'array',
        'admin_approved_date' => 'datetime',
        'actual_fees' => 'double',
        'discount_amount' => 'double',
    ];

    /**
     * RELATIONSHIP: Get the student details associated with this discount request.
     */
    public function student()
    {
        /**
         * belongsTo(RelatedModel, local_key, owner_key)
         * 1. Student::class -> The model to link to.
         * 2. 'roll_no' -> The column in 'fee_discount_requests' table.
         * 3. 'roll_no' -> The column in 'students' table.
         */
        return $this->belongsTo(Student::class, 'roll_no', 'roll_no');
    }
}