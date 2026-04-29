<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\FeeDiscountRequest;
use App\Models\SubmitFeesReceipt;
use App\Models\LateFeeSetting;
use Carbon\Carbon;
use App\Models\Course;

class Feessetup extends Model
{
    use SoftDeletes;

    protected $table = 'feessetup';

    protected static function booted()
    {
        static::addGlobalScope('order', function ($builder) {
            $builder->orderBy('id', 'desc');
        });
    }

    protected $fillable = [
        'course_id',
        'course',
        'year',
        'medium',
        'fees_name',
        'general_fees',
        'session',
        'description',
        'active_status',
        'updated_by',
        'slug',
        'fees_type',
        'student_type',
        'show_on_receipt',
    ];

    protected $casts = [
        'general_fees' => 'decimal:2'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * Get the current and previous semester fee setup for a Degree College Student based on their class/year.
     * Assuming the academic session runs from July to June.
     *
     * @param \App\Models\Student $student
     * @param int|null $studentYear Explicitly provide the student's current year (1, 2, 3...) or it will try to parse from class name.
     * @return array
     */
    public static function getSemesterFeeSetups($student, $studentYear = null)
    {
        // Session is July to June. Check the current month.
        $currentMonth       = Carbon::now()->month;
        $currentSession     = getCurrentSession();
        $currClassObj       = $student->schoolClass;
        $course             = Course::find($student->course);

        if (!$course) {
            return [];
        }

        $currentYear        = $currClassObj ? $currClassObj->year : 1;
        $totalYears         = $course->years;

        $baseSession        = $student->session ?: $currentSession;
        $sessionParts       = explode('-', $baseSession);
        $baseStartYear      = (int) $sessionParts[0];

        $currentSessionParts = explode('-', $currentSession);
        $currentStartYear    = (int) $currentSessionParts[0];

        $feeStructure = [];

        for ($i = 1; $i <= $totalYears; $i++) {
            // Calculate session for each year based on student's admission session
            $targetStartYear = $baseStartYear + ($i - 1);

            // Break out of the loop if the calculated session is in the future
            if ($targetStartYear > $currentStartYear) {
                break;
            }

            $targetEndYear   = $targetStartYear + 1;
            $targetSession   = $targetStartYear . '-' . $targetEndYear;

            // Fetch fees setup for this specific year and calculated session
            $fees = self::where('course_id', $course->id)
                ->where('year', $i)
                ->where('session', $targetSession)
                ->whereIn('medium', ['ALL', $student->medium ?? 'ALL'])
                ->get();

            $yearTotalFees = 0;
            $yearPaidAmount = 0;
            $yearDueAmount = 0;

            foreach ($fees as $fee) {
                // Determine paid amount for this specific fee setup
                $receipts = \App\Models\SubmitFeesReceipt::where('roll_no', $student->roll_no)
                    ->where('fees_type', $fee->slug)
                    ->where('session', $targetSession)
                    ->get();
                
                $feePaid = $receipts->sum('paid_amount') + $receipts->sum('discount');
                $feeDue = max(0, $fee->general_fees - $feePaid);

                // Attach to fee object for view access
                $fee->paid_amount = $feePaid;
                $fee->due_amount = $feeDue;
                $fee->payment_history = $receipts->map(function($receipt) {
                    return [
                        'amount' => $receipt->paid_amount,
                        'date' => $receipt->date_of_submit ? \Carbon\Carbon::parse($receipt->date_of_submit)->format('d-M-Y') : \Carbon\Carbon::parse($receipt->created_at)->format('d-M-Y')
                    ];
                })->toArray();

                $yearTotalFees += $fee->general_fees;
                $yearPaidAmount += $feePaid;
                $yearDueAmount += $feeDue;
            }

            $feeStructure[$i] = [
                'year'            => $i,
                'session'         => $targetSession,
                'is_current_year' => ($i == $currentYear), // Identifies if this is the student's current active year
                'fees'            => $fees,
                'total_fees'      => $yearTotalFees,
                'total_paid'      => $yearPaidAmount,
                'total_due'       => $yearDueAmount
            ];
        }
       // dd($feeStructure);
        return $feeStructure;
    }
}
