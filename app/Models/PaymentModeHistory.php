<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class PaymentModeHistory extends Model
{
    protected $table = 'payment_mode_history';
    protected $fillable = [
        'receipt_no',
        'payment_mode',
        'cheque_number',
        'cheque_issue_date',
        'upi_transaction_number',
        'upi_transaction_datetime',
        'amount',
        'fine',
        'roll_no',
        'added_by',
        'submitted_by'
    ];

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
