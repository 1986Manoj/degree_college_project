<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveConsideration extends Model
{
    use HasFactory;
    protected $table = 'leave_considerations';
      /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'staff_id', 'for_month', 'full_leave', 'half_leave',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'for_month' => 'integer',
        'full_leave' => 'integer',
        'half_leave' => 'integer',
    ];
}
