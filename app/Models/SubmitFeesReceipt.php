<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PaymentModeHistory;
class SubmitFeesReceipt extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'submit_fees_receipt';
    protected $fillable = [
        'receipt_no',
        'for_month',
        'roll_no',
        'name',
        'fees_type',
        'actual_fees',
        'fees_submit_status',
        'paid_amount',
        'due_amount',
        'total_pay_now',
        'date_of_submit',
        'submitted_by',
        'discount',
        'remark',
        'session',
        'fees_category'
    ];

    protected $casts = [
        'date_of_submit' => 'date' // Automatically casts 'date_of_submit' attribute to date format
    ];
      protected $dates = ['deleted_at']; // Ensure deleted_at is treated as a date
    
     public function feesSetup()
    {
        return $this->belongsTo(Feessetup::class, 'fees_type', 'slug');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'roll_no', 'roll_no');
    }


    public static function sumPaidAmountForFeesType($session, $feesType, $forMonth, $rollNo)
    {
        return self::where('session', $session)
            ->where('fees_type', $feesType)
            ->where('for_month', $forMonth)
            ->where('roll_no', $rollNo)
            ->sum('paid_amount');
    }

    public static function sumPaidAmountForTransport($session, $forMonth, $rollNo)
    {
        return self::where('session', $session)
            ->where('fees_type', 'TRANSPORT')
            ->where('for_month', $forMonth)
            ->where('roll_no', $rollNo)
            ->sum('paid_amount');
    }

    public static function sumDiscountAmountForFeesType($session, $feesType, $forMonth, $rollNo)
    {
        return self::where('session', $session)
            ->where('fees_type', $feesType)
            ->where('for_month', $forMonth)
            ->where('roll_no', $rollNo)
            ->sum('discount');
    }

    public static function sumOfDiscountAmountForMonth($session, $forMonth, $rollNo)
    {
        return self::where('session', $session)
            ->where('for_month', $forMonth)
            ->where('roll_no', $rollNo)
            ->sum('discount');
    }

    public static function sumOfPaidAmountForMonth($session, $forMonth, $rollNo)
    {
        return self::where('session', $session)
            ->where('for_month', $forMonth)
            ->where('roll_no', $rollNo)
            ->sum('paid_amount');
    }

    public static function sumOfPaidAmountForMonthWithoutTransport($session, $forMonth, $rollNo)
    {
        return self::where('session', $session)
            ->where('for_month', $forMonth)
            ->where('roll_no', $rollNo)
            ->where('fees_type','<>','TRANSPORT')
            ->sum('paid_amount');
    }

    public static function sumOfDiscountFeesForCurrentSession($session,$rollNo)
    {
        return self::where('session', $session)
            ->where('roll_no', $rollNo)
            ->sum('discount');
    }

    public static function sumOfPaidFeesForCurrentSession($session,$rollNo)
    {
        return self::where('session', $session)
            ->where('roll_no', $rollNo)
            ->sum('paid_amount');
    }

    /**
     * Get the user who submitted the fees receipt.
     */
    public function submittedByUser()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
    
     /**
     * Soft delete records based on receipt_no.
     */
    public static function softDeleteByReceiptNo($receiptNo)
    {
        return self::where('receipt_no', $receiptNo)->delete();
    }
    
     public static function getTotalDiscountByReceiptNo($receiptNo)
    {
        return self::where('receipt_no', $receiptNo)->sum('discount');
    }
    
    public function paymentHistory()
{
    return $this->hasMany(PaymentModeHistory::class, 'receipt_no', 'receipt_no');
}
//   public static function sumOfDiscountFeesForCurrentSession($session, $rollNo)
//     {
//         return self::where('session', $session)
//             ->where('roll_no', $rollNo)
//             ->sum('discount');
//     }

}
