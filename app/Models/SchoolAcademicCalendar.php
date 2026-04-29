<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class SchoolAcademicCalendar extends Model
{
    use SoftDeletes; // Add this line to use the softDeletes trait

    protected $table = 'school_academic_calendar';

    protected $fillable = [
        'session',
        'season',
        'title',
        'pic',
        'description',
        'start_date',
        'end_date',
        'total_days',
        'holiday',
        'valid_for',
        'school_class_ids',
        'holiday_type',
        'event_type',
        'add_by',
    ];

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'add_by');
    }

        /**
     * Get all unique dates within a given month for multiple calendar entries.
     *
     * @param int $month
     * @return \Illuminate\Support\Collection
     */
    public static function getUniqueDatesForMonth($month)
    {
        // Query the database to get all relevant calendar entries for the specified month
        $currentYear = getCurrentYear();
        $entries = SchoolAcademicCalendar::whereYear('start_date', $currentYear)
        ->whereMonth('start_date', $month)
        ->orWhere(function ($query) use ($month,$currentYear) {
            $query->whereYear('end_date', $currentYear)
                ->whereMonth('end_date', $month);
        })
        ->get();
        // Extract unique dates from the entries
        $uniqueDates = $entries->flatMap(function ($entry) use ($month) {
            $startDate = Carbon::createFromFormat('Y-m-d', $entry->start_date);
            $endDate = Carbon::createFromFormat('Y-m-d', $entry->end_date);
    
            $datesInMonth = collect();
    
            while ($startDate->lt($endDate) && $startDate->month == $month) {
                $datesInMonth->push($startDate->copy());
                $startDate->addDay();
            }
    
            // Check if the end_date is not equal to the last date added
            if (!$startDate->eq($endDate) && $startDate->month == $month) {
                $datesInMonth->push($startDate->copy());
            }
    
            return $datesInMonth;
        })->unique(function ($date) {
            return $date->toDateString();
        });
    
        return $uniqueDates;
    }
    
        public static function getUniqueHolidaysDatesForSession()
    {
        // Query the database to get all relevant calendar entries for the specified month
        $currentYear = getCurrentYear();
        $entries = SchoolAcademicCalendar::where('session',getCurrentSession())->get();
        // Extract unique dates from the entries
        $uniqueDates = $entries->flatMap(function ($entry) {
            $startDate = Carbon::createFromFormat('Y-m-d', $entry->start_date);
            $endDate = Carbon::createFromFormat('Y-m-d', $entry->end_date);

            $datesInMonth = collect();

            while ($startDate->lt($endDate)) {
                $datesInMonth->push($startDate->copy());
                $startDate->addDay();
            }

            // Check if the end_date is not equal to the last date added
            if (!$startDate->eq($endDate)) {
                $datesInMonth->push($startDate->copy());
            }

            return $datesInMonth;
        })->unique(function ($date) {
            return $date->toDateString();
        });

        return $uniqueDates;
    }
}
