<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Accounts\FeesController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubmitFeesReceipt;
use Carbon\Carbon;
use App\Models\EmpAttendance;
use App\Models\InventoryTransaction;
use App\Models\SchoolClass;
use App\Models\Staff;
use App\Models\Student;
use App\Models\StudentAttendance;
use PhpParser\Builder\Class_;
use Illuminate\Support\Facades\Auth;
class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
      //
    public function index($client)
    {

        $monthName          = Carbon::now()->format('F');
        $classes            = SchoolClass::all();
        $staffId            = Auth::user()->staff_id;


        return view('dashboard.index', compact([
            'client',
            'classes',
            'staffId'
        ]));
    }

    //
    public function contact($client)
    {
        return view('dashboard.contact', compact('client'));
    }

    //
    public function service($client)
    {
        return view('dashboard.service', compact('client'));
    }

    public function test($client)
    {

        return view('dashboard.test', compact('client'));
    }

    public function dashboardreport(Request $request, $client)
    {   
       
       
        changeDB($client);
        // if($client == 'rsv_public_school')
        // {
          
        //     loadAttendance();
        // }

        $staffId = $request->staff_id;
     
        $staff = Staff::where('staff_id',$staffId)->first();
        if($staff &&  $staff->can_access_app === 'YES')
        {
            $today = now(); // Get the current date and time
            $currentMonth = $today->month;
            $currentYear = $today->year;
            $currentSession = getCurrentSession();
            $daysInMonth = Carbon::now()->daysInMonth; // Get the number of days in the current month
            // Create an array of all dates in the current month
            $datesInMonth = [];
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $datesInMonth[] = Carbon::create($currentYear, $currentMonth, $day)->toDateString();
            }
    
            // Split session into start and end year
            list($startYear, $endYear) = explode('-', $currentSession);
    
            // Define the start and end dates for the session
            $startDate = Carbon::createFromDate($startYear, 4, 1); // Start from April
            $endDate = Carbon::createFromDate($endYear, 3, 31); // End at March
    
            // Create the base query with session filter
            $query         = SubmitFeesReceipt::where('session', $currentSession);
            $queryExpences = InventoryTransaction::where('session', $currentSession);
            // ========================= Today's Calculations =========================
    
            // Calculate today's tuition and other fees collection
            $todayTutionPlusOtherFeesColl = (clone $query)
                ->whereDate('date_of_submit', $today) // Use $today directly
                ->where('fees_type', '<>', 'TRANSPORT')
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
    
            // Today Transport Fees Collection
            $todayTransportFeesColl = (clone $query)
                ->whereDate('date_of_submit', $today)
                ->where('fees_type', 'TRANSPORT')
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
    
            // Today Other Fees Collection
            $todayOtherFeesColl = (clone $query)
                ->whereDate('date_of_submit', $today)
                ->where('fees_category', '<>', 'TUITION_FEES')
                ->where('fees_category', '<>', 'TRANSPORT_FEES')
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
    
            // Today Total Collection
            $todayTotalFeesColl = (clone $query)
                ->whereDate('date_of_submit', $today)
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
    
            // Today Tuition Fees Collection
            $todayTuitionFeesColl = (clone $query)
                ->whereDate('date_of_submit', $today)
                ->where('fees_category', 'TUITION_FEES')
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
    
            // Today Discount On Fees
            $todayDiscount = (clone $query)
                ->whereDate('date_of_submit', $today)
                ->sum('discount');
    
            // Today Expences
            $todayExpences = (clone $queryExpences)
                ->whereDate('created_at', $today)
                ->sum('paid_amount');
    
            // ========================= Current Month Calculations =========================
    
            $currentMonth = Carbon::now()->month;
            $currentYear = Carbon::now()->year;
            
            // Current Month Tuition and Other Fees Collection
            $currentMonthTutionPlusOtherFeesColl = (clone $query)
                ->whereMonth('date_of_submit', $currentMonth)
                ->whereYear('date_of_submit', $currentYear)
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
            
            // Current Month Transport Fees Collection
            $currentMonthTransportFeesColl = (clone $query)
                ->whereMonth('date_of_submit', $currentMonth)
                ->whereYear('date_of_submit', $currentYear)
                ->where('fees_type', 'TRANSPORT')
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
            
            // Current Month Other Fees Collection
            $currentMonthOtherFeesColl = (clone $query)
                ->whereMonth('date_of_submit', $currentMonth)
                ->whereYear('date_of_submit', $currentYear)
                ->where('fees_category', '!=', 'TUITION_FEES')
                ->where('fees_category', '!=', 'TRANSPORT_FEES')
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
            
            // Current Month Total Collection
            $currentMonthTotalFeesColl = (clone $query)
                ->whereMonth('date_of_submit', $currentMonth)
                ->whereYear('date_of_submit', $currentYear)
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
            
            // Current Month Tuition Fees Collection
            $currentMonthTuitionFeesColl = (clone $query)
                ->whereMonth('date_of_submit', $currentMonth)
                ->whereYear('date_of_submit', $currentYear)
                ->where('fees_category', 'TUITION_FEES')
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
            
            // Current Month Discount On Fees
            $currentMonthDiscount = (clone $query)
                ->whereMonth('date_of_submit', $currentMonth)
                ->whereYear('date_of_submit', $currentYear)
                ->sum('discount');
            
            // Current Month Expenses
            $currentMonthExpences = (clone $queryExpences)
                ->whereMonth('created_at', $currentMonth)
                ->whereYear('created_at', $currentYear)
                ->sum('paid_amount');
    
            // ========================= Current Session Calculations =========================
    
            // Current Session Tuition and Other Fees Collection
            $currentSessionTutionPlusOtherFeesColl = (clone $query)
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
    
            // Current Session Transport Fees Collection
            $currentSessionTransportFeesColl = (clone $query)
                ->where('fees_type', 'TRANSPORT')
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
    
            // Current Session Other Fees Collection
            $currentSessionOtherFeesColl = (clone $query)
                ->where('fees_category', '<>', 'TUITION_FEES')
                ->where('fees_category', '<>', 'TRANSPORT_FEES')
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
    
            // Current Session Total Collection
            $currentSessionTotalFeesColl = (clone $query)
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
    
            // Current Session Tuition Fees Collection
            $currentSessionTuitionFeesColl = (clone $query)
                ->where('fees_category', 'TUITION_FEES')
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');
    
            // Current Session Discount On Fees
            $currentSessionDiscount = (clone $query)
                ->sum('discount');
    
            // Curren Month Expences
            $currentSessionExpences = (clone $queryExpences)
                ->sum('paid_amount');
    
    
    
            // ========================= Prepare Monthly Date Wise Report Data =========================
            // Get Tuition + Other Fees
            $monthlyTutionPlusOtherFeesCollection = (clone $query)
                ->selectRaw('DATE(date_of_submit) as submit_date, SUM(paid_amount) as total_fees')
                ->where('paid_amount', '>', 0)
                ->whereMonth('date_of_submit', $currentMonth)
                ->groupBy('submit_date')
                ->where('fees_type', '<>', 'TRANSPORT')
                ->orderBy('submit_date', 'asc')
                ->get()
                ->pluck('total_fees', 'submit_date') // Get the result as a key-value pair (date => total_fees)
                ->toArray();
    
    
            // Get Transport
            $monthlyTransportFeesCollection = (clone $query)
                ->selectRaw('DATE(date_of_submit) as submit_date, SUM(paid_amount) as total_fees')
                ->where('paid_amount', '>', 0)
                ->whereMonth('date_of_submit', $currentMonth)
                ->groupBy('submit_date')
                ->where('fees_type', 'TRANSPORT')
                ->orderBy('submit_date', 'asc')
                ->get()
                ->pluck('total_fees', 'submit_date') // Get the result as a key-value pair (date => total_fees)
                ->toArray();
    
            // Get Tution
            $monthlyTutionFeesCollection = (clone $query)
                ->selectRaw('DATE(date_of_submit) as submit_date, SUM(paid_amount) as total_fees')
                ->where('paid_amount', '>', 0)
                ->whereMonth('date_of_submit', $currentMonth)
                ->groupBy('submit_date')
                ->where('fees_category', 'TUITION_FEES')
                ->orderBy('submit_date', 'asc')
                ->get()
                ->pluck('total_fees', 'submit_date') // Get the result as a key-value pair (date => total_fees)
                ->toArray();
            // Get Other
            $monthlyOtherFeesCollection = (clone $query)
                ->selectRaw('DATE(date_of_submit) as submit_date, SUM(paid_amount) as total_fees')
                ->where('paid_amount', '>', 0)
                ->whereMonth('date_of_submit', $currentMonth)
                ->groupBy('submit_date')
                ->where('fees_category', '<>', 'TUITION_FEES')
                ->where('fees_category', '<>', 'TRANSPORT_FEES')
                ->orderBy('submit_date', 'asc')
                ->get()
                ->pluck('total_fees', 'submit_date') // Get the result as a key-value pair (date => total_fees)
                ->toArray();
            // Get Total Fees
            $monthlyTotalFeesCollection = (clone $query)
                ->selectRaw('DATE(date_of_submit) as submit_date, SUM(paid_amount) as total_fees')
                ->where('paid_amount', '>', 0)
                ->whereMonth('date_of_submit', $currentMonth)
                ->groupBy('submit_date')
                ->orderBy('submit_date', 'asc')
                ->get()
                ->pluck('total_fees', 'submit_date') // Get the result as a key-value pair (date => total_fees)
                ->toArray();
            // Get Discount
            $monthlyDiscountFeesCollection = (clone $query)
                ->selectRaw('DATE(date_of_submit) as submit_date, SUM(discount) as total_fees')
                ->whereMonth('date_of_submit', $currentMonth)
                ->groupBy('submit_date')
                ->orderBy('submit_date', 'asc')
                ->get()
                ->pluck('total_fees', 'submit_date') // Get the result as a key-value pair (date => total_fees)
                ->toArray();
            //Expences
            $monthlyExpensesCollection = (clone $queryExpences)
                ->selectRaw('DATE(created_at) as created_date, SUM(paid_amount) as total_expenses')
                ->where('paid_amount', '>', 0)
                ->whereMonth('created_at', $currentMonth)
                ->groupBy('created_date')
                ->orderBy('created_date', 'asc')
                ->get()
                ->pluck('total_expenses', 'created_date') // Get the result as a key-value pair (date => total_expenses)
                ->toArray();
    
            // Initialize arrays for dates and values
            $monthArray                = [];
            $tuitionPlusOtherFeesArray = [];
            $transportFeesArray        = [];
            $tuitionFeesArray          = [];
            $otherFeesArray            = [];
            $discountFeesArray         = [];
            $totalFeesArray            = [];
            $totalExpencesArray        = [];
    
            foreach ($datesInMonth as $date) {
                // Format the date as 'dd-mm-yy'
                $formattedDate = Carbon::createFromFormat('Y-m-d', $date)->format('d-m-y');
    
                $monthArray[]                = $formattedDate; // Add formatted date to month array
                $tuitionPlusOtherFeesArray[] = isset($monthlyTutionPlusOtherFeesCollection[$date]) ? round($monthlyTutionPlusOtherFeesCollection[$date], 2) : round(0, 2);
                $transportFeesArray[]        = isset($monthlyTransportFeesCollection[$date]) ? round($monthlyTransportFeesCollection[$date], 2) : round(0, 2);
                $tuitionFeesArray[]          = isset($monthlyTutionFeesCollection[$date]) ? round($monthlyTutionFeesCollection[$date], 2) : round(0, 2);
                $otherFeesArray[]            = isset($monthlyOtherFeesCollection[$date]) ? round($monthlyOtherFeesCollection[$date], 2) : round(0, 2);
                $discountFeesArray[]         = isset($monthlyDiscountFeesCollection[$date]) ? round($monthlyDiscountFeesCollection[$date], 2) : round(0, 2);
                $totalFeesArray[]            = isset($monthlyTotalFeesCollection[$date]) ? round($monthlyTotalFeesCollection[$date], 2) : round(0, 2);
                $totalExpencesArray[]        = isset($monthlyExpensesCollection[$date]) ? round($monthlyExpensesCollection[$date], 2) : round(0, 2);
            }
            // ========================= Prepare Yearly Month Wise Report Data =========================
            // Define an array of months (April to March)
            $allMonths = [
                'April',
                'May',
                'June',
                'July',
                'August',
                'September',
                'October',
                'November',
                'December',
                'January',
                'February',
                'March'
            ];
            // Initialize arrays for months and values
            $currentSessionMonthArray         = $allMonths; // Pre-fill month array
            $currentsessionTransportFeesArray = array_fill(0, 12, 0); // Pre-fill values array with 0s
            $currentsessionTuitionFeesArray   = array_fill(0, 12, 0); // Pre-fill values array with 0s
            $currentsessionOtherFeesArray     = array_fill(0, 12, 0); // Pre-fill values array with 0s
            $currentsessionDiscountFeesArray  = array_fill(0, 12, 0); // Pre-fill values array with 0s
            $currentsessionTotalFeesArray     = array_fill(0, 12, 0); // Pre-fill values array with 0s
            $currentsessionExpencesArray      = array_fill(0, 12, 0); // Pre-fill values array with 0s
    
            // Transport Fees
            $yearlyTransportFeesCollection = (clone $query)
                ->whereBetween('date_of_submit', [$startDate, $endDate])
                ->where('paid_amount', '>', 0)
                ->where('fees_type', 'TRANSPORT')
                ->selectRaw('YEAR(date_of_submit) as year, MONTH(date_of_submit) as month, SUM(paid_amount) as total_fees')
                ->groupBy('year', 'month')
                ->orderBy('year', 'asc')
                ->orderBy('month', 'asc')
                ->get();
            foreach ($yearlyTransportFeesCollection as $data) {
                $monthName = Carbon::createFromDate($data->year, $data->month, 1)->format('F');
                $index = array_search($monthName, $allMonths);
                if ($index !== false) {
                    $currentsessionTransportFeesArray[$index] = round($data->total_fees, 2); // Assign total fees and round to 2 decimal places
                }
            }
    
            //Tution Fees
            $yearlyTuitionFeesCollection = (clone $query)
                ->whereBetween('date_of_submit', [$startDate, $endDate])
                ->where('paid_amount', '>', 0)
                ->where('fees_category', 'TUITION_FEES')
                ->selectRaw('YEAR(date_of_submit) as year, MONTH(date_of_submit) as month, SUM(paid_amount) as total_fees')
                ->groupBy('year', 'month')
                ->orderBy('year', 'asc')
                ->orderBy('month', 'asc')
                ->get();
            foreach ($yearlyTuitionFeesCollection as $data) {
                $monthName = Carbon::createFromDate($data->year, $data->month, 1)->format('F');
                $index = array_search($monthName, $allMonths);
                if ($index !== false) {
                    $currentsessionTuitionFeesArray[$index] = round($data->total_fees, 2); // Assign total fees and round to 2 decimal places
                }
            }
    
            //Other Fees
            $yearlyOtherFeesCollection = (clone $query)
                ->whereBetween('date_of_submit', [$startDate, $endDate])
                ->where('paid_amount', '>', 0)
                ->where('fees_category', '<>', 'TUITION_FEES')
                ->where('fees_category', '<>', 'TRANSPORT_FEES')
                ->selectRaw('YEAR(date_of_submit) as year, MONTH(date_of_submit) as month, SUM(paid_amount) as total_fees')
                ->groupBy('year', 'month')
                ->orderBy('year', 'asc')
                ->orderBy('month', 'asc')
                ->get();
            foreach ($yearlyOtherFeesCollection as $data) {
                $monthName = Carbon::createFromDate($data->year, $data->month, 1)->format('F');
                $index = array_search($monthName, $allMonths);
                if ($index !== false) {
                    $currentsessionOtherFeesArray[$index] = round($data->total_fees, 2); // Assign total fees and round to 2 decimal places
                }
            }
            //Discount Fees
            $yearlyDiscountFeesCollection = (clone $query)
                ->whereBetween('date_of_submit', [$startDate, $endDate])
                ->selectRaw('YEAR(date_of_submit) as year, MONTH(date_of_submit) as month, SUM(discount) as total_fees')
                ->groupBy('year', 'month')
                ->orderBy('year', 'asc')
                ->orderBy('month', 'asc')
                ->get();
    
            foreach ($yearlyDiscountFeesCollection as $data) {
                $monthName = Carbon::createFromDate($data->year, $data->month, 1)->format('F');
                $index = array_search($monthName, $allMonths);
                if ($index !== false) {
                    $currentsessionDiscountFeesArray[$index] = round($data->total_fees, 2); // Assign total fees and round to 2 decimal places
                }
            }
    
            //Total Fees
            $yearlyTotalFeesCollection = (clone $query)
                ->whereBetween('date_of_submit', [$startDate, $endDate])
                ->selectRaw('YEAR(date_of_submit) as year, MONTH(date_of_submit) as month, SUM(paid_amount) as total_fees')
                ->groupBy('year', 'month')
                ->orderBy('year', 'asc')
                ->orderBy('month', 'asc')
                ->get();
    
            foreach ($yearlyTotalFeesCollection as $data) {
                $monthName = Carbon::createFromDate($data->year, $data->month, 1)->format('F');
                $index = array_search($monthName, $allMonths);
                if ($index !== false) {
                    $currentsessionTotalFeesArray[$index] = round($data->total_fees, 2); // Assign total fees and round to 2 decimal places
                }
            }
            //Total Fees
            $yearlyTotalFeesCollection = (clone $query)
                ->whereBetween('date_of_submit', [$startDate, $endDate])
                ->selectRaw('YEAR(date_of_submit) as year, MONTH(date_of_submit) as month, SUM(paid_amount) as total_fees')
                ->groupBy('year', 'month')
                ->orderBy('year', 'asc')
                ->orderBy('month', 'asc')
                ->get();
    
            $yearlyExpensesCollection = (clone $queryExpences)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, SUM(paid_amount) as total_fees')
                ->groupBy('year', 'month')
                ->orderBy('year', 'asc')
                ->orderBy('month', 'asc')
                ->get();
    
            foreach ($yearlyExpensesCollection as $data) {
                $monthName = Carbon::createFromDate($data->year, $data->month, 1)->format('F');
                $index = array_search($monthName, $allMonths);
                if ($index !== false) {
                    $currentsessionExpencesArray[$index] = round($data->total_fees, 2); // Assign total fees and round to 2 decimal places
                }
            }
    
    
            /************************************Staff Attendance********************************************** */
    
            $today = Carbon::today(); // You can adjust the date if needed
    
            // Step 1: Get the list of all employees
            $allEmployees = Staff::all(); // Assuming 'id', 'first_name', 'middle_name', 'last_name' fields exist
    
            // Step 2: Get attendance for today (both first entry time and exit time)
            $empAttendance = EmpAttendance::select('empid', \DB::raw('MIN(time) as first_entry_time'), \DB::raw('MAX(time) as exit_time'))
                ->whereDate('time', $today)
                ->groupBy('empid')
                ->get()
                ->keyBy('empid'); // Getting attendance in the format [empid => attendance object]
    
            // Step 3: Create a list of employees with attendance status, first entry time, and exit time
            $employeeAttendanceList = $allEmployees->map(function ($employee) use ($empAttendance) {
                $attendance = $empAttendance->get($employee->staff_id);
                return [
                    'empid' => $employee->staff_id,
                    'pic'   => $employee->pic,
                    'contact_no' => $employee->contact_no,
                    'name' => getFullName($employee->first_name, $employee->middle_name, $employee->last_name),
                    'status' => $attendance ? 'Present' : 'Absent',
                    'first_entry_time' => $attendance ? $attendance->first_entry_time : null, // Get first entry time if available
                    'exit_time' => $attendance ? $attendance->exit_time : null, // Get exit time if available
                ];
            });
    
            // Step 4: Sort the list by employee name
            $employeeAttendanceList = $employeeAttendanceList->sortBy('name')->values(); // Sort by name and reindex
    
            // Step 5: Count total present and absent employees
            $totalPresent = $employeeAttendanceList->filter(function ($employee) {
                return $employee['status'] === 'Present';
            })->count();
    
            $totalAbsent = $employeeAttendanceList->filter(function ($employee) {
                return $employee['status'] === 'Absent';
            })->count();
    
            // Optional: return the employee list along with the total counts
            $staffAttendance = [
                'total_present' => $totalPresent,
                'total_absent' => $totalAbsent,
                'employees' => $employeeAttendanceList,
            ];
    
            /***********************************Student Attendance******************************************************* */
    
            $today = Carbon::today(); // Step 1: Get today's date
    
            // Step 2: Get all students
            $allStudents = Student::all(); // Ensure these fields exist: 'id', 'first_name', 'middle_name', 'last_name'
    
            // Step 3: Get attendance for today
            $stdAttendance = StudentAttendance::select('roll_no')
                ->whereDate('created_at', $today)
                ->groupBy('roll_no')
                ->get()
                ->keyBy('roll_no'); // Getting attendance in the format [roll_no => attendance object]
    
            // Step 4: Create a list of students with attendance status
            $studentAttendanceList = $allStudents->map(function ($student) use ($stdAttendance) {
                // Check if the student is present based on attendance
                $isPresent = $stdAttendance->has($student->roll_no);
                return [
                    'roll_no'    => $student->roll_no,
                    'name'       => getFullName($student->first_name, $student->middle_name, $student->last_name),
                    'class'      => $student->schoolClass->class_name . " " . $student->section,
                    'father'     => $student->father_name,
                    'contact'    => $student->father_contact,
                    'status'     => $isPresent ? 'Present' : 'Absent',
                ];
            });
    
            // Step 5: Sort the list by student name
            $studentAttendanceList = $studentAttendanceList->sortBy('name')->values(); // Sort by name and reindex
    
            // Step 6: Count total present and absent students
            $totalPresent = $studentAttendanceList->filter(function ($student) {
                return $student['status'] === 'Present';
            })->count();
    
            $totalAbsent = $studentAttendanceList->filter(function ($student) {
                return $student['status'] === 'Absent';
            })->count();
    
            // Optional: return the student list along with the total counts
            $studentAttendance = [
                'total_present' => $totalPresent,
                'total_absent' => $totalAbsent,
                'students' => $studentAttendanceList,
            ];
    
            /***********************************Student Attendance******************************************************* */
    
            $today = Carbon::today(); // Step 1: Get today's date
    
            // Step 2: Get all students
            $allStudents = Student::all(); // Ensure these fields exist: 'id', 'first_name', 'middle_name', 'last_name'
    
            // Step 3: Get attendance for today
            $stdAttendance = StudentAttendance::select('roll_no')
                ->whereDate('created_at', $today)
                ->where('attendance_status', "1")
                ->groupBy('roll_no')
                ->get()
                ->keyBy('roll_no'); // Getting attendance in the format [roll_no => attendance object]
    
            // Step 4: Create a list of students with attendance status
            $studentAttendanceList = $allStudents->map(function ($student) use ($stdAttendance) {
                // Check if the student is present based on attendance
                $isPresent = $stdAttendance->has($student->roll_no);
                return [
                    'roll_no'    => $student->roll_no,
                    'name'       => getFullName($student->first_name, $student->middle_name, $student->last_name),
                    'class'      => $student->schoolClass->class_name . " " . $student->section,
                    'father'     => $student->father_name,
                    'class_name'     => $student->schoolClass->class_name ,
                    'section'     => $student->section,
                    'gender'     => $student->gender,
                    'contact'    => $student->father_contact,
                    'status'     => $isPresent ? 'Present' : 'Absent',
                    'pic'        =>  $student->pic
                ];
            });
    
            // Step 5: Sort the list by student name
            $studentAttendanceList = $studentAttendanceList->sortBy('name')->values(); // Sort by name and reindex
    
            // Step 6: Count total present and absent students
            $totalPresent = $studentAttendanceList->filter(function ($student) {
                return $student['status'] === 'Present';
            })->count();
    
            $totalAbsent = $studentAttendanceList->filter(function ($student) {
                return $student['status'] === 'Absent';
            })->count();
    
            // Optional: return the student list along with the total counts
            $studentAttendance = [
                'total_present' => $totalPresent,
                'total_absent' => $totalAbsent,
                'students' => $studentAttendanceList,
            ];
            /*************************************Today Attendance List******************************************** */
    
            // Query staff whose birthday is today
            $staffWithBirthdayToday = Staff::whereMonth('dob', $today->month)
                ->whereDay('dob', $today->day)
                ->get()
                ->map(function ($staff) {
                    return [
                        'name' => getFullName($staff->first_name, $staff->middle_name, $staff->last_name),
                        'dob' => $staff->dob,
                        'role' => 'Staff',
                        'id' => $staff->staff_id,
    
                    ];
                });
    
            // Query students whose birthday is today, along with class and section
            $studentsWithBirthdayToday = Student::whereMonth('dob', $today->month)
                ->whereDay('dob', $today->day)
                ->get()
                ->map(function ($student) {
                    return [
                        'name' => getFullName($student->first_name, $student->middle_name, $student->last_name),
                        'dob' => $student->dob,
                        'role' => 'Student',
                        'id' => $student->roll_no,
                        'class' => $student->schoolClass ? $student->schoolClass->class_name . " " . $student->section : 'N/A',  // Assuming class relationship or field
                        // Assuming section relationship or field
                    ];
                });
    
            // Convert both lists to collections before merging
            $staffWithBirthdayToday = collect($staffWithBirthdayToday); // Ensure staff data is a collection
            $studentsWithBirthdayToday = collect($studentsWithBirthdayToday); // Ensure student data is a collection
    
            // Merge both collections (staff and students)
            $birthdayList = $staffWithBirthdayToday->merge($studentsWithBirthdayToday);
    
            /*************************************************************************************/
            $dashboardReport = [
                'status'                             => "SUCCESS",
                'client'                             => $client,
                'todayTuitionPlusOtherFees'          => $todayTutionPlusOtherFeesColl,
                'todayTransportFees'                 => $todayTransportFeesColl,
                'todayOtherFees'                     => $todayOtherFeesColl,
                'todayTotalFees'                     => $todayTotalFeesColl,
                'todayTuitionFees'                   => $todayTuitionFeesColl,
                'todayDiscount'                      => $todayDiscount,
                'todayExpences'                      => $todayExpences,
                'currentMonthTuitionPlusOtherFees'   => $currentMonthTutionPlusOtherFeesColl,
                'currentMonthTransportFees'          => $currentMonthTransportFeesColl,
                'currentMonthOtherFees'              => $currentMonthOtherFeesColl,
                'currentMonthTotalFees'              => $currentMonthTotalFeesColl,
                'currentMonthTuitionFees'            => $currentMonthTuitionFeesColl,
                'currentMonthDiscount'               => $currentMonthDiscount,
                'currentMonthExpences'               => $currentMonthExpences,
                'currentSessionTuitionPlusOtherFees' => round($currentSessionTutionPlusOtherFeesColl, 2),
                'currentSessionTransportFees'        => round($currentSessionTransportFeesColl, 2),
                'currentSessionOtherFees'            => round($currentSessionOtherFeesColl, 2),
                'currentSessionTotalFees'            => round($currentSessionTotalFeesColl, 2),
                'currentSessionTuitionFees'          => round($currentSessionTuitionFeesColl, 2),
                'currentSessionDiscount'             => round($currentSessionDiscount, 2),
                'currentSessionExpence'              => round($currentSessionExpences, 2),
                'monthArray'                         => $monthArray,
                'tuitionPlusOtherFeesArray'          => $tuitionPlusOtherFeesArray,
                'transportFeesArray'                 => $transportFeesArray,
                'tuitionFeesArray'                   => $tuitionFeesArray,
                'otherFeesArray'                     => $otherFeesArray,
                'discountFeesArray'                  => $discountFeesArray,
                'totalFeesArray'                     => $totalFeesArray,
                'totalExpencesArray'                 => $totalExpencesArray,
                'allMonths'                          => $currentSessionMonthArray,
                'currentsessionTransportFeesArray'   => $currentsessionTransportFeesArray,
                'currentsessionTuitionFeesArray'     => $currentsessionTuitionFeesArray,
                'currentsessionOtherFeesArray'       => $currentsessionOtherFeesArray,
                'currentsessionDiscountFeesArray'    => $currentsessionDiscountFeesArray,
                'currentsessionTotalFeesArray'       => $currentsessionTotalFeesArray,
                'currentsessionExpencesArray'        => $currentsessionExpencesArray,
                'staffAttendance'                    => $staffAttendance,
                'studentAttendance'                  => $studentAttendance,
                'birthdayList'                       => $birthdayList,
                'currentSession'                     => getCurrentSession()
            ];
    
            return response()->json($dashboardReport);
        }
        else
        {
            $dashboardReport = [
                'status'                             => "FAILED",
                'client'                             => $client,
                ];
            return response()->json($dashboardReport);
        }
        
    }

    public function getStudentAttendance($client, $classId)
    {
        $today = Carbon::today();
        $students = null;
        if ($classId === 'ALL') {
            // Assuming you have a relationship between Student and Class
            $students = Student::all();
        } else {
            // Assuming you have a relationship between Student and Class
            $students = Student::where('class', $classId)->get();
        }


        // Get today's attendance for the selected class
        $stdAttendance = StudentAttendance::select('roll_no')
            ->whereDate('created_at', $today)
            ->whereIn('roll_no', $students->pluck('roll_no')) // Ensure to filter only for students in the selected class
            ->groupBy('roll_no')
            ->get()
            ->keyBy('roll_no');

        // Prepare attendance list
        $studentAttendanceList = $students->map(function ($student) use ($stdAttendance) {
            // Check if the student is present based on attendance
            $isPresent = $stdAttendance->has($student->roll_no);
            return [
                'roll_no'    => $student->roll_no,
                'name'       => getFullName($student->first_name, $student->middle_name, $student->last_name),
                'class'      => $student->schoolClass->class_name . " " . $student->section,
                'father'     => $student->father_name,
                'contact'    => $student->father_contact,
                'status'     => $isPresent ? 'Present' : 'Absent',
            ];
        });

        // Count total present and absent students
                // Step 6: Count total present and absent students
        $totalPresent = $studentAttendanceList->filter(function ($student) {
            return $student['status'] === 'Present';
        })->count();

        $totalAbsent = $studentAttendanceList->filter(function ($student) {
            return $student['status'] === 'Absent';
        })->count();

        return response()->json([
            'students' => $studentAttendanceList,
            'total_present' => $totalPresent,
            'total_absent' => $totalAbsent,
        ]);
    }

    public function getBirthdaysToday()
    {
        $today = Carbon::today(); // Get today's date

        // Query staff whose birthday is today
        $staffWithBirthdayToday = Staff::whereMonth('dob', $today->month)
            ->whereDay('dob', $today->day)
            ->get()
            ->map(function ($staff) {
                return [
                    'name' => getFullName($staff->first_name, $staff->middle_name, $staff->last_name),
                    'dob' => $staff->dob,
                    'role' => 'Staff',
                    'id' => $staff->staff_id,
                ];
            });

        // Query students whose birthday is today
        $studentsWithBirthdayToday = Student::whereMonth('dob', $today->month)
            ->whereDay('dob', $today->day)
            ->with('class', 'section') // Assuming relationships are defined
            ->get()
            ->map(function ($student) {
                return [
                    'name' => getFullName($student->first_name, $student->middle_name, $student->last_name),
                    'dob' => $student->dob,
                    'role' => 'Student',
                    'id' => $student->roll_no,
                    'class' => $student->class->name ?? 'N/A',
                    'section' => $student->section->name ?? 'N/A',
                ];
            });

        // Convert both lists to collections before merging
        $staffWithBirthdayToday = collect($staffWithBirthdayToday);
        $studentsWithBirthdayToday = collect($studentsWithBirthdayToday);

        // Merge both collections (staff and students)
        $birthdayList = $staffWithBirthdayToday->merge($studentsWithBirthdayToday)->sortBy('name')->values();

        // Return as JSON response
        return response()->json($birthdayList);
    }
}
