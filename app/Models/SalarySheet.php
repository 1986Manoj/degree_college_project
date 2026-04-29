<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalarySheet extends Model
{
    protected $fillable = [
        'emp_id',
        'for_month',
        'for_year',
        'total_taken_leaves',
        'total_working_days',
        'total_holidays',
        'total_full_days',
        'total_half_days',
        'total_full_days_salary',
        'considerable_full_days_salary',
        'considerable_half_days_salary',
        'cut_salary_for_full_days',
        'cut_salary_for_half_days',
        'total_pay_salary',
        'add_by',
        'per_day_salary',
        'granted_salary',
    ];


      // Relationship with Staff model
      public function staff()
      {
          return $this->belongsTo(Staff::class, 'emp_id', 'staff_id');
      }

}
