<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SchoolClass;
use App\Models\StudentAttendance;

class StudentAttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showStudentAttendance(Request $request, $client)
    {
        $classes    = SchoolClass::all();
        $session    = getCurrentSession();
        $sections   = config('constants.SECTIONS', []);
        $mediums    = config('constants.MEDIUM', []);
        $sides      = config('constants.SIDE', []);
        $streams    = config('constants.STREAM', []);
        return view('dashboard.students.student_attendance', compact(['client','classes','session','sections','sides','mediums','streams']));
    }
    
    
    
// public function filterStudentAttendance(Request $request, $client)
// {
//     changeDB($client);

//     $from = $request->from_date;
//     $to = $request->to_date;
//     $class = getClassName($request->class);
    

//     // 1. Calculate Max Working Days correctly
//     $maxDays = StudentAttendance::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
//         ->select(\DB::raw('COUNT(DISTINCT DATE(created_at)) as days'))
//         ->first()->days ?? 0;

//     // 2. The Subquery: Get clean counts from attendance table ONLY first
//     $attendanceData = StudentAttendance::select(
//             'roll_no',
//             'name',
//             'class',
//             'section',
//             \DB::raw('SUM(CASE WHEN attendance_status = 1 THEN 1 ELSE 0 END) as present_count')
//         )
//         ->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
//         ->groupBy('roll_no', 'name', 'class', 'section');

//     // 3. Now Wrap it and Join with Students for filtering (Medium, Stream, Side)
//     // This prevents the "multiplication" of counts
//     $query = \DB::table(\DB::raw("({$attendanceData->toSql()}) as attendance"))
//         ->mergeBindings($attendanceData->getQuery()) // Pass the date parameters to the subquery
//         ->join('students', 'attendance.roll_no', '=', 'students.roll_no')
//         // Ensure we only get one student record even if duplicates exist
//         ->whereRaw('students.id = (SELECT MAX(id) FROM students s2 WHERE s2.roll_no = attendance.roll_no)')
//         ->select('attendance.*', 'students.medium', 'students.stream', 'students.side','students.pic','students.father_contact');

//     // 4. Apply filters to the wrapped query
//     if ($request->class && $request->class !== 'ALL') $query->where('attendance.class', $class);
//     if ($request->section && $request->section !== 'ALL') $query->where('attendance.section', $request->section);
//     if ($request->medium && $request->medium !== 'ALL') $query->where('students.medium', $request->medium);
//     if ($request->stream && $request->stream !== 'ALL') $query->where('students.stream', $request->stream);
//     if ($request->side && $request->side !== 'ALL') $query->where('students.side', $request->side);

//     $students = $query->get();

//     return response()->json([
//         'max_days' => (int)$maxDays,
//         'students' => $students
//     ]);
// }

public function filterStudentAttendance(Request $request, $client)
{
    changeDB($client);

    $from = $request->from_date;
    $to   = $request->to_date;
    $session = getCurrentSession();
    $systemSetting = getSystemSetting();
    $sessionStartDate   = $systemSetting->current_session_start_date;
    $sessionStart =  $sessionStartDate.'00:00:00';
    $todayStart   = date('Y-m-d') . ' 00:00:00';
    $todayEnd     = date('Y-m-d') . ' 23:59:59';

    /*
    |--------------------------------------------------------------------------
    | Working Days
    |--------------------------------------------------------------------------
    */

    $maxDays = StudentAttendance::whereBetween('created_at', [
            $from . ' 00:00:00',
            $to   . ' 23:59:59'
        ])
        ->where('session',$session)
        ->selectRaw('COUNT(DISTINCT DATE(created_at)) as days')
        ->value('days') ?? 0;

    $sessionTotalDays = StudentAttendance::whereBetween('created_at', [
            $sessionStart,
            $todayEnd
        ])
         ->where('session',$session)
        ->selectRaw('COUNT(DISTINCT DATE(created_at)) as days')
        ->value('days') ?? 0;

    /*
    |--------------------------------------------------------------------------
    | Attendance Subqueries
    |--------------------------------------------------------------------------
    */

    $filteredAttendance = StudentAttendance::select(
            'roll_no',
            \DB::raw('COUNT(DISTINCT CASE WHEN attendance_status = 1 THEN DATE(created_at) END) as range_present_count')
        )
        ->whereBetween('created_at', [
            $from . ' 00:00:00',
            $to   . ' 23:59:59'
        ])
        ->where('session',$session)
        ->groupBy('roll_no');

    $sessionAttendance = StudentAttendance::select(
            'roll_no',
            \DB::raw('COUNT(DISTINCT CASE WHEN attendance_status = 1 THEN DATE(created_at) END) as session_present_count')
        )
        ->whereBetween('created_at', [
            $sessionStart,
            $todayEnd
        ])
         ->where('session',$session)
        ->groupBy('roll_no');

    $todayAttendance = StudentAttendance::select(
            'roll_no',
            \DB::raw('MAX(attendance_status) as attendance_status')
        )
        ->whereBetween('created_at', [
            $todayStart,
            $todayEnd
        ])
         ->where('session',$session)
        ->groupBy('roll_no');

    /*
    |--------------------------------------------------------------------------
    | Main Query
    |--------------------------------------------------------------------------
    */

    $query = \DB::table('students')

        // ✅ Only Non-Deleted Students (change if your column differs)
        ->whereNull('students.deleted_at')

        // ✅ Only Current Session (change value/column if needed)
        ->where('students.session', $session)

        ->leftJoinSub($filteredAttendance, 'f_attn', function ($join) {
            $join->on('students.roll_no', '=', 'f_attn.roll_no');
        })
        ->leftJoinSub($sessionAttendance, 's_attn', function ($join) {
            $join->on('students.roll_no', '=', 's_attn.roll_no');
        })
        ->leftJoinSub($todayAttendance, 't_attn', function ($join) {
            $join->on('students.roll_no', '=', 't_attn.roll_no');
        })

        ->select(
            'students.roll_no',
            \DB::raw('MAX(students.student_full_name) as student_full_name'),
            \DB::raw('MAX(students.father_name) as father_name'),
            \DB::raw('MAX(students.class) as class'),
            \DB::raw('MAX(students.section) as section'),
            \DB::raw('MAX(students.medium) as medium'),
            \DB::raw('MAX(students.stream) as stream'),
            \DB::raw('MAX(students.side) as side'),
            \DB::raw('MAX(students.pic) as pic'),
            \DB::raw('MAX(students.father_contact) as father_contact'),

            \DB::raw('COALESCE(f_attn.range_present_count,0) as present_count'),
            \DB::raw('COALESCE(s_attn.session_present_count,0) as session_present_count'),

            \DB::raw("
                CASE 
                    WHEN t_attn.attendance_status = 1 THEN 'Present'
                    WHEN t_attn.attendance_status = 0 THEN 'Absent'
                    ELSE 'Not Marked'
                END as today_status
            "),

            \DB::raw("
                CASE 
                    WHEN $maxDays > 0 
                    THEN ROUND((COALESCE(f_attn.range_present_count,0) / $maxDays) * 100,2)
                    ELSE 0
                END as range_percentage
            "),

            \DB::raw("
                CASE 
                    WHEN $sessionTotalDays > 0 
                    THEN ROUND((COALESCE(s_attn.session_present_count,0) / $sessionTotalDays) * 100,2)
                    ELSE 0
                END as session_percentage
            ")
        )

        ->groupBy(
            'students.roll_no',
            'f_attn.range_present_count',
            's_attn.session_present_count',
            't_attn.attendance_status'
        );

    /*
    |--------------------------------------------------------------------------
    | Apply All Filters
    |--------------------------------------------------------------------------
    */

    if ($request->class && $request->class !== 'ALL')
        $query->where('students.class', $request->class);

    if ($request->section && $request->section !== 'ALL')
        $query->where('students.section', $request->section);

    if ($request->medium && $request->medium !== 'ALL')
        $query->where('students.medium', $request->medium);

    if ($request->stream && $request->stream !== 'ALL')
        $query->where('students.stream', $request->stream);

    if ($request->side && $request->side !== 'ALL')
        $query->where('students.side', $request->side);

    $students = $query->get();

    return response()->json([
        'filter_range_max_days' => (int)$maxDays,
        'session_total_days'    => (int)$sessionTotalDays,
        'school_name'           => getSchoolNameByClass($client,$request->class),
        'students'              => $students,
      
    ]);
}


public function filterStudentAttendanceByRollNO(Request $request, $client)
{
   
    changeDB($client);
  
    $request->validate([
        'roll_no'   => 'required',
        'from_date' => 'nullable|date',
        'to_date'   => 'nullable|date',
    ]);

    /*
    |--------------------------------------------------------------------------
    | 1️⃣ Get Session
    |--------------------------------------------------------------------------
    */
    $session = getCurrentSession(); 
    $systemSetting = getSystemSetting();
    $sessionStartDate   = $systemSetting->current_session_start_date;
    $currentSessionName = $session;

    /*
    |--------------------------------------------------------------------------
    | 2️⃣ Date Handling
    |--------------------------------------------------------------------------
    */
    $from = $request->filled('from_date')
        ? $request->from_date
        : $sessionStartDate;

    $to = $request->filled('to_date')
        ? $request->to_date
        : date('Y-m-d');

    $fromDateTime = $from . ' 00:00:00';
    $toDateTime   = $to   . ' 23:59:59';

    $rollNo = $request->roll_no;

    /*
    |--------------------------------------------------------------------------
    | 3️⃣ Student Info (Current Session + Not Deleted)
    |--------------------------------------------------------------------------
    */
    $student = \DB::table('students')
        ->whereNull('deleted_at')
        ->where('session', $currentSessionName)
        ->where('roll_no', $rollNo)
        ->first();

    if (!$student) {
        return response()->json([
            'message' => 'Student not found in current session'
        ], 404);
    }

    /*
    |--------------------------------------------------------------------------
    | 4️⃣ Daily Attendance
    |--------------------------------------------------------------------------
    */
    $dailyAttendance = StudentAttendance::select(
            \DB::raw('DATE(created_at) as attendance_date'),
            \DB::raw("
                CASE 
                    WHEN MAX(attendance_status) = 1 THEN 'Present'
                    WHEN MAX(attendance_status) = 0 THEN 'Absent'
                    ELSE 'Not Marked'
                END as status
            ")
        )
        ->where('roll_no', $rollNo)
        ->where('session', $session)
        ->whereBetween('created_at', [$fromDateTime, $toDateTime])
        ->groupBy(\DB::raw('DATE(created_at)'))
        ->orderBy('attendance_date')
        ->get();

    /*
    |--------------------------------------------------------------------------
    | 5️⃣ Summary Calculation
    |--------------------------------------------------------------------------
    */
    $workingDays = StudentAttendance::whereBetween('created_at', [$fromDateTime, $toDateTime])
        ->selectRaw('COUNT(DISTINCT DATE(created_at)) as days')
         ->where('session', $session)
        ->value('days') ?? 0;

    $presentDays = StudentAttendance::where('roll_no', $rollNo)
        ->where('attendance_status', 1)
         ->where('session', $session)
        ->whereBetween('created_at', [$fromDateTime, $toDateTime])
        ->selectRaw('COUNT(DISTINCT DATE(created_at)) as days')
        ->value('days') ?? 0;

    $absentDays = $workingDays - $presentDays;

    $percentage = $workingDays > 0
        ? round(($presentDays / $workingDays) * 100, 2)
        : 0;

    /*
    |--------------------------------------------------------------------------
    | 6️⃣ Return Response
    |--------------------------------------------------------------------------
    */
    return response()->json([
        'from_date'     => $from,
        'to_date'       => $to,
        'working_days'  => (int) $workingDays,
        'present_days'  => (int) $presentDays,
        'absent_days'   => (int) $absentDays,
        'percentage'    => $percentage,

        'student' => $student,
        'daily_attendance' => $dailyAttendance
    ]);
}





}
