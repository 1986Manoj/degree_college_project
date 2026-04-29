<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\SchoolCalendar;
use App\Models\StaffSchoolTimingSetting;
use App\Models\Staff;
use App\Models\EmpAttendance;
use App\Models\ApplyLeaveForStaff;
use App\Models\DailyAttendanceSummary;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
class StaffAttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    
    //  public function storeDailyAttendanceByCron()
    // {
    //         $schools = [
    //                 'sister_neetu_international_intermediate_college',
    //                 'sandbox_inter_collage',
    //                 'rsv_public_school',
    //                 'hm_public_school',
    //                 'blooming_rose_academy',
    //                 'cambridge_international_english_school'
    //             ];
                
    //             foreach ($schools as $school) {
    //             changeDB($school);
            
    //         $today = now()->toDateString();
    //         $dayName = now()->format('l');
    //         $currentSession = getCurrentSession(); 
        
    //         // 1. Holiday Check (Sirf data nikal ke rakh lein, abhi priority nahi denge)
    //         $holiday = SchoolCalendar::where('session', $currentSession)
    //                     ->whereIn('holiday_for', ['ALL', 'STAFF'])
    //                     ->whereDate('start_date', '<=', $today)
    //                     ->whereDate('end_date', '>=', $today)
    //                     ->first();
        
    //         // 2. Timing Settings (Punches check karne ke liye zaroori hai)
    //         // Agar chutti ke din koi aaye to use normal working day ke timing se hi judge karenge
    //         $timing = StaffSchoolTimingSetting::whereDate('start_date', '<=', $today)
    //                     ->whereDate('end_date', '>=', $today)
    //                     ->where('session',$currentSession)
    //                     ->first();
        
    //         $allStaff = Staff::all();
        
    //         foreach ($allStaff as $staff) {
                
    //             // --- STEP 1: PUNCH CHECK (Sabse Pehle) ---
    //             // Agar staff ne aaj punch kiya hai, to chahe Sunday ho ya Holiday, hum use PRESENT mark karenge
    //             $punches = EmpAttendance::where('empid', $staff->staff_id)
    //                         ->whereDate('time', $today)
    //                         ->orderBy('time', 'asc')
    //                         ->get();
        
    //             if ($punches->isNotEmpty()) {
    //                 $firstIn = $punches->first()->time;
    //                 $lastOut = $punches->last()->time;
                    
    //                 // Default status logic
    //                 $status = 'PRESENT';
    //                 $remarks = ($holiday) ? 'Working on Holiday' : (($dayName === 'Sunday') ? 'Working on Sunday' : 'On Time');
        
    //                 if ($timing) {
    //                     $timeStatus = $timing->getTimeStatus($today, $firstIn, $lastOut);
    //                     $actualIn = Carbon::parse($firstIn);
    //                     $schoolStart = Carbon::parse($timing->start_time);
    //                     $graceInTime = $schoolStart->copy()->addMinutes($timing->relief_time);
        
    //                     $status = ($timeStatus == 'Half') ? 'HALF_DAY' : 'PRESENT';
        
    //                     if ($status == 'PRESENT' && $actualIn->gt($schoolStart)) {
    //                         $status = 'LATE';
    //                         $remarks .= ' (Late)';
    //                     }
    //                 }
                    
    //                  $this->updateSummary($staff, $today, $status, $remarks, $firstIn, $lastOut);
    //                 continue; // Punch mil gaya to aage ke holiday checks skip karein
    //             }
        
    //             // --- STEP 2: HOLIDAY CHECK (Agar Punch Nahi Mila) ---
    //             if ($holiday) {
    //                   $this->updateSummary($staff, $today, 'HOLIDAY', $holiday->title);
    //                 continue;
    //             }
        
    //             // --- STEP 3: SUNDAY CHECK (Agar Punch aur Holiday dono nahi hain) ---
    //             if ($dayName === 'Sunday') {
    //                  $this->updateSummary($staff, $today, 'SUNDAY', 'Weekly Off');
    //                 continue;
    //             }
        
    //             // --- STEP 4: LEAVE CHECK ---
    //             $leave = ApplyLeaveForStaff::where('staff_id', $staff->staff_id)
    //                 ->where('approved_by_principal_status', 'YES')
    //                 ->where('approved_by_admin', 'YES')
    //                 ->where(function ($query) use ($today) {
    //                     $query->where(function ($q) use ($today) {
    //                         $q->whereDate('from_date', $today)->whereNull('to_date');
    //                     })
    //                     ->orWhere(function ($q) use ($today) {
    //                         $q->whereDate('from_date', '<=', $today)->whereDate('to_date', '>=', $today);
    //                     });
    //                 })->first();
        
    //             if ($leave) {
    //                 $status = ($leave->leave_type == 'Half Day Leave') ? 'HALF_DAY' : 'LEAVE';
    //               $this->updateSummary($staff, $today, $status, $leave->leave_type, null, null, $leave->id);
    //             } else {
    //                 // --- STEP 5: FINAL ABSENT ---
    //                 $this->updateSummary($staff, $today, 'ABSENT', 'No punch & No approved leave');
    //             }
    //         }
        
    //         // return "Process Completed for $today";
    //             }
    // }
    
    
// public function storeDailyAttendanceByCron($target_school = null, $from_date = null, $to_date = null)
// {
//     // 1. School list setup
//     $all_schools = [
//         'sister_neetu_international_intermediate_college',
//         'sandbox_inter_collage',
//         'rsv_public_school',
//         'hm_public_school',
//         'blooming_rose_academy',
//         'cambridge_international_english_school'
//     ];

//     // Agar school pass kiya hai toh sirf wahi, warna saare
//     $schools = $target_school ? [$target_school] : $all_schools;

//     // 2. Date Range setup
//     $startDate = $from_date ? Carbon::parse($from_date) : now();
//     $endDate = $to_date ? Carbon::parse($to_date) : now();
//   // dd($startDate,$endDate);
//     foreach ($schools as $school) {
//         changeDB($school);

//         // Date loop (Agar range hai toh har din ke liye chalega)
//         for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            
//             $today = $date->toDateString();
//             $dayName = $date->format('l');
//             $currentSession = getCurrentSession();

//             // 1. Holiday Check
//             $holiday = SchoolCalendar::where('session', $currentSession)
//                 ->whereIn('holiday_for', ['ALL', 'STAFF'])
//                 ->whereDate('start_date', '<=', $today)
//                 ->whereDate('end_date', '>=', $today)
//                 ->first();

//             // 2. Timing Settings
//             $timing = StaffSchoolTimingSetting::whereDate('start_date', '<=', $today)
//                 ->whereDate('end_date', '>=', $today)
//                 ->where('session', $currentSession)
//                 ->first();

//             $allStaff = Staff::all();

//             foreach ($allStaff as $staff) {
//                 // --- STEP 1: PUNCH CHECK ---
//                 $punches = EmpAttendance::where('empid', $staff->staff_id)
//                     ->whereDate('time', $today)
//                     ->orderBy('time', 'asc')
//                     ->get();

//                 if ($punches->isNotEmpty()) {
//                     $firstIn = $punches->first()->time;
//                     $lastOut = $punches->last()->time;

//                     $status = 'PRESENT';
//                     $remarks = ($holiday) ? 'Working on Holiday' : (($dayName === 'Sunday') ? 'Working on Sunday' : 'On Time');

//                     if ($timing) {
//                         $timeStatus = $timing->getTimeStatus($today, $firstIn, $lastOut);
//                         $actualIn = Carbon::parse($firstIn);
//                         $schoolStart = Carbon::parse($timing->start_time);

//                         $status = ($timeStatus == 'Half') ? 'HALF_DAY' : 'PRESENT';

//                         if ($status == 'PRESENT' && $actualIn->gt($schoolStart)) {
//                             $status = 'LATE';
//                             $remarks .= ' (Late)';
//                         }
//                     }

//                     $this->updateSummary($staff, $today, $status, $remarks, $firstIn, $lastOut);
//                     continue; 
//                 }

//                 // --- STEP 2: HOLIDAY CHECK ---
//                 if ($holiday) {
//                     $this->updateSummary($staff, $today, 'HOLIDAY', $holiday->title);
//                     continue;
//                 }

//                 // --- STEP 3: SUNDAY CHECK ---
//                 if ($dayName === 'Sunday') {
//                     $this->updateSummary($staff, $today, 'SUNDAY', 'Weekly Off');
//                     continue;
//                 }

//                 // --- STEP 4: LEAVE CHECK ---
//                 $leave = ApplyLeaveForStaff::where('staff_id', $staff->staff_id)
//                     ->where('approved_by_principal_status', 'YES')
//                     ->where('approved_by_admin', 'YES')
//                     ->where(function ($query) use ($today) {
//                         $query->where(function ($q) use ($today) {
//                             $q->whereDate('from_date', $today)->whereNull('to_date');
//                         })
//                         ->orWhere(function ($q) use ($today) {
//                             $q->whereDate('from_date', '<=', $today)->whereDate('to_date', '>=', $today);
//                         });
//                     })->first();

//                 if ($leave) {
//                     $status = ($leave->leave_type == 'Half Day Leave') ? 'HALF_DAY' : 'LEAVE';
//                     $this->updateSummary($staff, $today, $status, $leave->leave_type, null, null, $leave->id);
//                 } else {
//                     $this->updateSummary($staff, $today, 'ABSENT', 'No punch & No approved leave');
//                 }
//             }
//         }
//     }
// }

public function storeDailyAttendanceByCron($target_school = null, $from_date = null, $to_date = null)
{
    // 1. School list setup
    $all_schools = [
        'sister_neetu_international_intermediate_college',
        'sandbox_inter_collage',
        'rsv_public_school',
        'hm_public_school',
        'blooming_rose_academy',
        'cambridge_international_english_school'
    ];

    // Agar school pass kiya hai toh sirf wahi, warna saare
    $schools = $target_school ? [$target_school] : $all_schools;

    // 2. Date Range setup
    $startDate = $from_date ? Carbon::parse($from_date) : now();
    $endDate = $to_date ? Carbon::parse($to_date) : now();

    foreach ($schools as $school) {
        changeDB($school);

        // Date loop
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            
            $today = $date->toDateString();
            $dayName = $date->format('l');
            $currentSession = getCurrentSession();

            // 1. Holiday Check
            $holiday = SchoolCalendar::where('session', $currentSession)
                ->whereIn('holiday_for', ['ALL', 'STAFF'])
                ->whereDate('start_date', '<=', $today)
                ->whereDate('end_date', '>=', $today)
                ->first();

            // 2. Timing Settings
            $timing = StaffSchoolTimingSetting::whereDate('start_date', '<=', $today)
                ->whereDate('end_date', '>=', $today)
                ->where('session', $currentSession)
                ->first();

            $allStaff = Staff::all();

            foreach ($allStaff as $staff) {
                // --- STEP 1: PUNCH CHECK ---
                $punches = EmpAttendance::where('empid', $staff->staff_id)
                    ->whereDate('time', $today)
                    ->orderBy('time', 'asc')
                    ->get();

                if ($punches->isNotEmpty()) {
                    $firstIn = $punches->first()->time;
                    $lastOut = $punches->last()->time;

                    // Yahan logic update kiya gaya hai
                    if ($holiday) {
                        $status = 'HOLIDAY';
                        $remarks = 'Working on Holiday: ' . $holiday->title;
                    } elseif ($dayName === 'Sunday') {
                        $status = 'SUNDAY';
                        $remarks = 'Working on Sunday';
                    } else {
                        $status = 'PRESENT';
                        $remarks = 'On Time';

                        if ($timing) {
                            $timeStatus = $timing->getTimeStatus($today, $firstIn, $lastOut);
                            $actualIn = Carbon::parse($firstIn);
                            $schoolStart = Carbon::parse($timing->start_time);

                            $status = ($timeStatus == 'Half') ? 'HALF_DAY' : 'PRESENT';

                            if ($status == 'PRESENT' && $actualIn->gt($schoolStart)) {
                                $status = 'LATE';
                                $remarks .= ' (Late)';
                            }
                        }
                    }

                    $this->updateSummary($staff, $today, $status, $remarks, $firstIn, $lastOut);
                    continue; 
                }

                // --- STEP 2: HOLIDAY CHECK ---
                if ($holiday) {
                    $this->updateSummary($staff, $today, 'HOLIDAY', $holiday->title);
                    continue;
                }

                // --- STEP 3: SUNDAY CHECK ---
                if ($dayName === 'Sunday') {
                    $this->updateSummary($staff, $today, 'SUNDAY', 'Weekly Off');
                    continue;
                }

                // --- STEP 4: LEAVE CHECK ---
                $leave = ApplyLeaveForStaff::where('staff_id', $staff->staff_id)
                    ->where('approved_by_principal_status', 'YES')
                    ->where('approved_by_admin', 'YES')
                    ->where(function ($query) use ($today) {
                        $query->where(function ($q) use ($today) {
                            $q->whereDate('from_date', $today)->whereNull('to_date');
                        })
                        ->orWhere(function ($q) use ($today) {
                            $q->whereDate('from_date', '<=', $today)->whereDate('to_date', '>=', $today);
                        });
                    })->first();

                if ($leave) {
                    $status = ($leave->leave_type == 'Half Day Leave') ? 'HALF_DAY' : 'LEAVE';
                    $this->updateSummary($staff, $today, $status, $leave->leave_type, null, null, $leave->id);
                } else {
                    $this->updateSummary($staff, $today, 'ABSENT', 'No punch & No approved leave');
                }
            }
        }
    }
}
    
    // Updated Helper Function
    public function updateSummary($staff, $date, $status, $remarks, $in = null, $out = null, $leaveId = null) {
        DailyAttendanceSummary::updateOrInsert(
            ['staff_id' => (string)$staff->staff_id, 'attendance_date' => $date],
            [
                'staff_name' => $staff->full_name,
                'first_in' => $in ? date('H:i:s', strtotime($in)) : null,
                'last_out' => $out ? date('H:i:s', strtotime($out)) : null,
                'status' => $status,
                'leave_id' => $leaveId,
                'is_approved_leave' => $leaveId ? 'YES' : 'NO', // Agar leave table se data aaya to YES
                'remarks' => $remarks,
                'session' => getCurrentSession(), // session handle karein
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
    
    
// public function getAttendanceSummary(Request $request, $client)
// {
//     changeDB($client);
    
//     $validator = Validator::make($request->all(), [
//         'staff_id'  => 'nullable|string',
//         'from_date' => 'nullable|date',
//         'to_date'   => 'nullable|date',
//     ]);

//     if ($validator->fails()) {
//         return response()->json(['error' => $validator->errors()], 422);
//     }

//     try {
//         $from = $request->from_date ?? now()->startOfMonth()->toDateString();
//         $to = $request->to_date ?? now()->toDateString();
//         $currentSession = getCurrentSession();

//         // 1. Metadata Calculations (School-wide stats)
//         $start = \Carbon\Carbon::parse($from);
//         $end = \Carbon\Carbon::parse($to);
//         $totalDaysInRange = $start->diffInDays($end) + 1;

//         // Calculate Sundays in range
//         $sundaysCount = 0;
//         $tempDate = $start->copy();
//         while ($tempDate <= $end) {
//             if ($tempDate->isSunday()) $sundaysCount++;
//             $tempDate->addDay();
//         }
        
       

//         // Calculate Calendar Holidays in range
//         $holidaysInRange = SchoolCalendar::where('session', $currentSession)
//             ->whereIn('holiday_for', ['ALL', 'STAFF'])
//             ->where(function ($q) use ($from, $to) {
//                 $q->whereBetween('start_date', [$from, $to])
//                   ->orWhereBetween('end_date', [$from, $to]);
//             })->get()->sum(function($h) use ($start, $end) {
//                 $hStart = Carbon::parse($h->start_date);
//                 $hEnd = Carbon::parse($h->end_date ?? $h->start_date);
//                 $overlapStart = $hStart->max($start);
//                 $overlapEnd = $hEnd->min($end);
//                 return $overlapStart->diffInDays($overlapEnd) + 1;
//             });
            
//             // dd($holidaysInRange);
            

//         $standardWorkingDays = $totalDaysInRange - ($sundaysCount + $holidaysInRange);
//         //dd($totalDaysInRange , $sundaysCount , $holidaysInRange);
//         // 2. Fetch Attendance Data with Eager Loaded Staff Relation
//         $query = DailyAttendanceSummary::with(['staff' => function($q) {
//                 $q->select('staff_id', 'pic'); // Fetch only necessary columns
//             }])
//             ->whereBetween('attendance_date', [$from, $to]);
        
//         if ($request->filled('staff_id')) {
//             $query->where('staff_id', $request->staff_id);
//         }

//         // Order by Date DESC so daily_logs show latest first
//         $attendances = $query->orderBy('attendance_date', 'desc')->get();
        
//         $groupedData = $attendances->groupBy('staff_id');
//         $finalReport = [];

//         foreach ($groupedData as $staffId => $records) {
//             $firstRec = $records->first();
            
//             // Staff Picture from Relationship
//             $rawImage = $firstRec->staff ? $firstRec->staff->pic : ''; 
//             $staffPic = $rawImage 
//                         ? asset($rawImage) 
//                         : asset('uploads/defaults/user-avatar.png');

//             $dailyLogs = [];
//             foreach ($records as $log) {
//                 // Calculate Working Hours
//                 $wh = '00:00';
//                 if ($log->first_in && $log->last_out) {
//                     $diff = \Carbon\Carbon::parse($log->first_in)->diff(\Carbon\Carbon::parse($log->last_out));
//                     $wh = $diff->format('%H:%I');
//                 }

//                 $dailyLogs[] = [
//                     'date'          => \Carbon\Carbon::parse($log->attendance_date)->format('d-m-Y'),
//                     'day'           => \Carbon\Carbon::parse($log->attendance_date)->format('l'),
//                     'in_time'       => $log->first_in ? \Carbon\Carbon::parse($log->first_in)->format('h:i A') : '--',
//                     'out_time'      => $log->last_out ? \Carbon\Carbon::parse($log->last_out)->format('h:i A') : '--',
//                     'working_hours' => $wh,
//                     'status'        => $log->status,
//                     'remarks'       => $log->remarks
//                 ];
//             }

//             // Summary counters
//             $c = [
//                 'p'  => $records->where('status', 'PRESENT')->count(),
//                 'l'  => $records->where('status', 'LATE')->count(),
//                 'hd' => $records->where('status', 'HALF_DAY')->count(),
//                 'ab' => $records->where('status', 'ABSENT')->count(),
//                 'lv' => $records->where('status', 'LEAVE')->count(),
//                 'od' => $records->where('status', 'OFFICIAL_DUTY')->count(),
//                 'ho' => $records->where('status', 'HOLIDAY')->count(),
//                 'su' => $records->where('status', 'SUNDAY')->count(),
//                 'sl' => $records->where('status', 'SHORT_LEAVE')->count(),
//             ];

//             // Individual staff working days (Total - their specific Sundays/Holidays records)
            
//             $staffWorkingDays = $totalDaysInRange - ($c['ho'] + $c['su']);

//             $finalReport[] = [
//                 'staff_id'   => $staffId,
//                 'staff_name' => $firstRec->staff_name,
//                 'staff_pic'  => $staffPic,
//                 'summary'    => [
//                     'total_working_days'   => max(0, $staffWorkingDays),
//                     'present_day'          => $c['p'] + $c['l'] + $c['od'],
//                     'total_present_day'    => $c['p'] + $c['l'] + $c['hd'] + $c['od'],
//                     'total_late_day'       => $c['l'],
//                     'total_half_day'       => $c['hd'],
//                     'total_absent_day'     => $c['ab'],
//                     'total_leave_day'      => $c['lv'],
//                     'total_official_duty'  => $c['od'],
//                     'total_holiday'        => $c['ho'],
//                     'total_sunday'         => $c['su'],
//                     'total_short_leave'    => $c['sl'],
//                 ],
//                 'daily_logs' => $dailyLogs
//             ];
//         }

//         // 3. Final Sort: Staff Name Ascending (A to Z)
//         $sortedData = collect($finalReport)
//             ->sortBy('staff_name', SORT_NATURAL|SORT_FLAG_CASE)
//             ->values()
//             ->all();

//         return response()->json([
//             'success'  => true,
//             'metadata' => [
//                 'school'                => $client,
//                 'from_date'             => $start->format('d-m-Y'),
//                 'to_date'               => $end->format('d-m-Y'),
//                 'total_days_in_range'   => $totalDaysInRange,
//                 'standard_working_days' => max(0, $standardWorkingDays),
//                 'total_staff_count'     => count($sortedData),
//                 'today_attendance'      => $this->getTodayAttendance($staffId)
//             ],
//             'data' => $sortedData
//         ], 200);

//     } catch (\Exception $e) {
//         return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
//     }
// }

public function getAttendanceSummary(Request $request, $client)
{
    changeDB($client);
    
    $validator = Validator::make($request->all(), [
        'staff_id'  => 'nullable|string',
        'from_date' => 'nullable|date',
        'to_date'   => 'nullable|date',
    ]);

    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()], 422);
    }

    try {
        $from = $request->from_date ?? now()->startOfMonth()->toDateString();
        $to = $request->to_date ?? now()->toDateString();
        $currentSession = getCurrentSession();

        // 1. Metadata Calculations
        $start = \Carbon\Carbon::parse($from);
        $originalEnd = \Carbon\Carbon::parse($to);
        
        // --- YAHAN CHANGE HAI ---
        // Agar to_date aaj se aage ki hai, toh calculations ke liye sirf aaj tak hi consider karein
        $end = $originalEnd->gt(now()) ? now()->startOfDay() : $originalEnd;
        
        $totalDaysInRange = $start->diffInDays($end) + 1;

        // Calculate Sundays in range (using updated $end)
        $sundaysCount = 0;
        $tempDate = $start->copy();
        while ($tempDate <= $end) {
            if ($tempDate->isSunday()) $sundaysCount++;
            $tempDate->addDay();
        }

        // Calculate Calendar Holidays in range (using updated $end)
        $holidaysInRange = SchoolCalendar::where('session', $currentSession)
            ->whereIn('holiday_for', ['ALL', 'STAFF'])
            ->where(function ($q) use ($from, $end) {
                $toDateLimit = $end->toDateString();
                $q->whereBetween('start_date', [$from, $toDateLimit])
                  ->orWhereBetween('end_date', [$from, $toDateLimit]);
            })->get()->sum(function($h) use ($start, $end) {
                $hStart = \Carbon\Carbon::parse($h->start_date);
                $hEnd = \Carbon\Carbon::parse($h->end_date ?? $h->start_date);
                $overlapStart = $hStart->max($start);
                $overlapEnd = $hEnd->min($end);
                
                if ($overlapStart > $overlapEnd) return 0;
                return $overlapStart->diffInDays($overlapEnd) + 1;
            });

        $standardWorkingDays = $totalDaysInRange - ($sundaysCount + $holidaysInRange);

        // 2. Fetch Attendance Data (Original $to can be used here as DB won't have future records anyway)
        $query = DailyAttendanceSummary::with(['staff' => function($q) {
                $q->select('staff_id', 'pic'); 
            }])
            ->whereBetween('attendance_date', [$from, $to]);
        
        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }

        $attendances = $query->orderBy('attendance_date', 'desc')->get();
        $groupedData = $attendances->groupBy('staff_id');
        $finalReport = [];

        foreach ($groupedData as $staffId => $records) {
            $firstRec = $records->first();
            
            $rawImage = $firstRec->staff ? $firstRec->staff->pic : ''; 
            $staffPic = $rawImage 
                        ? asset($rawImage) 
                        : asset('uploads/defaults/user-avatar.png');

            $dailyLogs = [];
            foreach ($records as $log) {
                $wh = '00:00';
                if ($log->first_in && $log->last_out) {
                    $diff = \Carbon\Carbon::parse($log->first_in)->diff(\Carbon\Carbon::parse($log->last_out));
                    $wh = $diff->format('%H:%I');
                }

                $dailyLogs[] = [
                    'date'          => \Carbon\Carbon::parse($log->attendance_date)->format('d-m-Y'),
                    'day'           => \Carbon\Carbon::parse($log->attendance_date)->format('l'),
                    'in_time'       => $log->first_in ? \Carbon\Carbon::parse($log->first_in)->format('h:i A') : '--',
                    'out_time'      => $log->last_out ? \Carbon\Carbon::parse($log->last_out)->format('h:i A') : '--',
                    'working_hours' => $wh,
                    'status'        => $log->status,
                    'remarks'       => $log->remarks
                ];
            }

            $c = [
                'p'  => $records->where('status', 'PRESENT')->count(),
                'l'  => $records->where('status', 'LATE')->count(),
                'hd' => $records->where('status', 'HALF_DAY')->count(),
                'ab' => $records->where('status', 'ABSENT')->count(),
                'lv' => $records->where('status', 'LEAVE')->count(),
                'od' => $records->where('status', 'OFFICIAL_DUTY')->count(),
                'ho' => $records->where('status', 'HOLIDAY')->count(),
                'su' => $records->where('status', 'SUNDAY')->count(),
                'sl' => $records->where('status', 'SHORT_LEAVE')->count(),
            ];

            // Staff specific working days based on capped $totalDaysInRange
            $staffWorkingDays = $totalDaysInRange - ($c['ho'] + $c['su']);

            $finalReport[] = [
                'staff_id'   => $staffId,
                'staff_name' => $firstRec->staff_name,
                'staff_pic'  => $staffPic,
                'summary'    => [
                    'total_working_days'   => max(0, $staffWorkingDays),
                    'present_day'          => $c['p'] + $c['l'] + $c['od'],
                    'total_present_day'    => $c['p'] + $c['l'] + $c['hd'] + $c['od'],
                    'total_late_day'       => $c['l'],
                    'total_half_day'       => $c['hd'],
                    'total_absent_day'     => $c['ab'],
                    'total_leave_day'      => $c['lv'],
                    'total_official_duty'  => $c['od'],
                    'total_holiday'        => $c['ho'],
                    'total_sunday'         => $c['su'],
                    'total_short_leave'    => $c['sl'],
                ],
                'daily_logs' => $dailyLogs
            ];
        }

        $sortedData = collect($finalReport)
            ->sortBy('staff_name', SORT_NATURAL|SORT_FLAG_CASE)
            ->values()
            ->all();

        return response()->json([
            'success'  => true,
            'metadata' => [
                'school'                => $client,
                'from_date'             => $start->format('d-m-Y'),
                'to_date'               => $originalEnd->format('d-m-Y'), // Shows requested date
                'calculation_upto'      => $end->format('d-m-Y'),      // Shows capped date
                'total_days_in_range'   => $totalDaysInRange,
                'standard_working_days' => max(0, $standardWorkingDays),
                'total_staff_count'     => count($sortedData),
                'today_attendance'      => isset($staffId) ? $this->getTodayAttendance($staffId) : null
            ],
            'data' => $sortedData
        ], 200);

    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}


    public function updateAttendanceStatus(Request $request, $client)
    {
   
            changeDB($client);
    

        // 2. Validation
        $validator = Validator::make($request->all(), [
            'staff_id' => 'required|string',
            'date'     => 'required|date',
            'status'   => 'required|string|in:OFFICIAL_DUTY', // Sirf OD allow hai
            'remark'   => 'required|string|max:255',        // Remark mandatory hai
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 400);
        }

        try {
            
            // 3. DailyAttendanceSummary table mein record find karein
            // Note: Table name 'DailyAttendanceSummary' use kiya hai
            $attendance = DB::table('daily_attendance_summary')
                            ->where('staff_id', $request->staff_id)
                            ->whereDate('attendance_date', $request->date) // Column name 'date' check kar lein
                            ->first();
            
            if ($attendance) {
          
                // Agar record pehle se hai (LATE/HALF_DAY), toh update karein
                DB::table('daily_attendance_summary')
                    ->where('staff_id', $request->staff_id)
                    ->where('attendance_date', $request->date)
                    ->update([
                        'status'  => $request->status,
                        'remarks' => $request->remark,
                        'updated_at' => now()
                    ]);
            } 

            return response()->json([
                'success' => true,
                'message' => 'Attendance updated to OFFICIAL_DUTY successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function getTodayAttendance($staffId)
{
    // Aaj ki date start (00:00:00) aur end (23:59:59)
    $todayStart = Carbon::today()->startOfDay();
    $todayEnd = Carbon::today()->endOfDay();

    // Aaj ke saare records fetch karein uss staff id ke liye
    $attendance = EmpAttendance::where('empid', $staffId)
        ->whereBetween('time', [$todayStart, $todayEnd])
        ->orderBy('time', 'asc')
        ->get();

    if ($attendance->isEmpty()) {
        return response()->json(['message' => 'Aaj ki koi entry nahi mili.'], 404);
    }

    // Pehla record entry hoga, aakhri record exit
    $entryRecord = $attendance->first();
    $exitRecord = $attendance->count() > 1 ? $attendance->last() : null;

    return response()->json([
        'staff_id'   => $staffId,
        'date'       => Carbon::today()->format('d-m-Y'),
        'entry_time' => Carbon::parse($entryRecord->time)->format('h:i A'),
        'exit_time'  => $exitRecord ? Carbon::parse($exitRecord->time)->format('h:i A') : 'N/A'
    ]);
}


public function generateBulkSalaryReport(Request $request, $client)
{
    changeDB($client);
    
    $validator = Validator::make($request->all(), [
        'from_date'       => 'required|date',
        'to_date'         => 'required|date',
        'full_day_value'  => 'nullable|numeric', 
        'half_day_value'  => 'nullable|numeric', 
    ]);

    if ($validator->fails()) {
        return response()->json(['success' => false, 'error' => $validator->errors()], 422);
    }

    try {
        $from = $request->from_date;
        $to = $request->to_date;
        $maxPaidAbsents = (float)($request->full_day_value ?? 0);
        $maxHalfToFull = (float)($request->half_day_value ?? 0);

        $start = \Carbon\Carbon::parse($from);
        $end = \Carbon\Carbon::parse($to);
        $totalDaysInMonth = $start->diffInDays($end) + 1;

        $staffs = Staff::where('active_status', 'ACTIVE')->get();
        $attendances = DailyAttendanceSummary::whereBetween('attendance_date', [$from, $to])
            ->orderBy('attendance_date', 'asc')
            ->get()
            ->groupBy('staff_id');

        $finalReport = [];

        // --- Summary Variables ---
        $totalBaseSum = 0;
        $totalPayableSum = 0;

        foreach ($staffs as $staff) {
            $records = $attendances->get($staff->staff_id) ?? collect();
            $isDaily = strtoupper($staff->staff_pay_roll_type ?? '') == 'DAILY';
            
            $presentCount = 0;
            $halfDayCount = 0;
            $absentCount = 0;
            $holidaySundayCount = 0; 
            $workedOnSunHo = 0;      

            foreach ($records as $log) {
                $status = strtoupper($log->status);
                $hasPunch = ($log->first_in && $log->last_out);

                if (in_array($status, ['PRESENT', 'LATE', 'OFFICIAL_DUTY'])) {
                    $presentCount++;
                } elseif ($status == 'HALF_DAY') {
                    $halfDayCount++;
                } elseif ($status == 'ABSENT') {
                    $absentCount++;
                } elseif (in_array($status, ['SUNDAY', 'HOLIDAY'])) {
                    if ($isDaily) {
                        if ($hasPunch) $workedOnSunHo++;
                    } else {
                        $holidaySundayCount++;
                    }
                }
            }

            $baseSalary = (float) str_replace(',', '', $staff->salary ?? 0);
            
            if ($isDaily) {
                $perDaySalary = $baseSalary;
                $presentSalary = ($presentCount + $workedOnSunHo) * $perDaySalary;
                $halfDaySalary = ($halfDayCount * 0.5) * $perDaySalary;
                $absentPaidSalary = 0; 
                $totalWorkedDays = $presentCount + $workedOnSunHo;
                $totalOffDaysPaid = 0;
                
                // For Summary calculation: Daily base is per_day * total_days
                $staffExpectedBase = $baseSalary * $totalDaysInMonth;
            } else {
                $perDaySalary = $baseSalary / $totalDaysInMonth;
                $basePaidCount = $presentCount + $holidaySundayCount;
                $presentSalary = $basePaidCount * $perDaySalary;

                $fullFromHD = min($halfDayCount, $maxHalfToFull);
                $remHD = max(0, $halfDayCount - $maxHalfToFull);
                $hdPayableDays = ($fullFromHD * 1.0) + ($remHD * 0.5);
                $halfDaySalary = $hdPayableDays * $perDaySalary;

                $paidAbsentsCount = min($absentCount, $maxPaidAbsents);
                $absentPaidSalary = $paidAbsentsCount * $perDaySalary;
                
                $totalWorkedDays = $presentCount;
                $totalOffDaysPaid = $holidaySundayCount;

                // For Summary calculation: Monthly base is fixed
                $staffExpectedBase = $baseSalary;
            }

            $totalPayable = $presentSalary + $halfDaySalary + $absentPaidSalary;

            // Update Totals for Summary
            $totalBaseSum += $staffExpectedBase;
            $totalPayableSum += $totalPayable;
            
            $school = getSchoolInfo($client);

            $finalReport[] = [
                'staff_id'              => $staff->staff_id,
                'staff_name'            => $staff->full_name,
                'staff_pic'             => $staff->pic ? asset($staff->pic) : null,
                'post'                  => $staff->post,
                'joining_date'          => $staff->joining_date,
                'bank_branch_ifsc_code' => $staff->bank_branch_ifsc_code,
                'epfo_account_no'       => $staff->epfo_account_no,
                'bank_name'             => $staff->bank_name,
                'location'              => $school->city,
                'pan_no'                => $staff->pan_no,
                'bank_account_no'       => $staff->bank_account_no,
                'school_name'           => $school->school_name,
                'logo'                  => 'https://sniic.in/'.$school->logo,
                
                'daily_logs' => $records->map(fn($log) => [
                    'date' => \Carbon\Carbon::parse($log->attendance_date)->format('d-m-Y'),
                    'status' => $log->status,
                    'in_time' => $log->first_in ? \Carbon\Carbon::parse($log->first_in)->format('h:i A') : '--',
                    'out_time' => $log->last_out ? \Carbon\Carbon::parse($log->last_out)->format('h:i A') : '--',
                ]),
                'salary_info' => [
                    'base_salary' => $baseSalary,
                    'per_day_salary' => round($perDaySalary, 2),
                    'payroll_type' => $isDaily ? 'DAILY' : 'MONTHLY',
                ],
                'breakdown' => [
                    'present_salary' => round($presentSalary, 2),
                    'half_day_salary' => round($halfDaySalary, 2),
                    'absent_paid_salary' => round($absentPaidSalary, 2),
                ],
                'attendance_summary' => [
                    'total_days' => $totalDaysInMonth,
                    'present' => $totalWorkedDays,
                    'half_day' => $halfDayCount,
                    'absent' => $absentCount,
                    'holiday_sunday' => $totalOffDaysPaid,
                ],
                'payable_details' => [
                    'total_payable' => round($totalPayable, 2),
                ]
            ];
        }

        return response()->json([
            'success' => true, 
            'data' => $finalReport,
            'summary' => [
                'total_base_salary' => round($totalBaseSum, 2),
                'total_payable' => round($totalPayableSum, 2),
                'total_deduction' => round($totalBaseSum - $totalPayableSum, 2),
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}


}
