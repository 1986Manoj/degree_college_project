<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class StaffSchoolTimingSetting extends Model
{
    use HasFactory;

    protected $table = 'staff_school_timing_setting';

    protected $fillable = [
        'session',
        // 'season', // Season removed as per your requirement
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'relief_time',
        'add_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'add_by');
    }

    /**
     * Check if the new date range overlaps with any existing range for the same session.
     */
    public static function isOverlapping($session, $startDate, $endDate, $excludeId = null)
    {
        $query = self::where('session', $session)
            ->where(function ($q) use ($startDate, $endDate) {
                $q->where(function ($inner) use ($startDate, $endDate) {
                    // Case 1: Existing start_date is between new range
                    $inner->whereBetween('start_date', [$startDate, $endDate])
                        // Case 2: Existing end_date is between new range
                        ->orWhereBetween('end_date', [$startDate, $endDate])
                        // Case 3: New range is completely inside an existing range
                        ->orWhere(function ($deepInner) use ($startDate, $endDate) {
                            $deepInner->where('start_date', '<=', $startDate)
                                      ->where('end_date', '>=', $endDate);
                        });
                });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    public function getTimeStatus($date, $inTime, $outTime)
    {
        $inputDate = Carbon::parse($date);
        $inputInTime = Carbon::parse($inTime)->setDate($inputDate->year, $inputDate->month, $inputDate->day);
        $inputOutTime = Carbon::parse($outTime)->setDate($inputDate->year, $inputDate->month, $inputDate->day);
        
        $timingSetting = $this->whereDate('start_date', '<=', $inputDate)
            ->whereDate('end_date', '>=', $inputDate)
            ->first();

        if ($timingSetting) {
            $expectedInTime = Carbon::parse($timingSetting->start_time)
                ->setDate($inputDate->year, $inputDate->month, $inputDate->day)
                ->addMinutes($timingSetting->relief_time);

            $expectedOutTime = Carbon::parse($timingSetting->end_time)
                ->setDate($inputDate->year, $inputDate->month, $inputDate->day);
            
            if ($inputInTime->lessThanOrEqualTo($expectedInTime) && $inputOutTime->greaterThanOrEqualTo($expectedOutTime)) {
                return 'Full';
            } else {
                return 'Half';
            }
        }

        return null;
    }
}