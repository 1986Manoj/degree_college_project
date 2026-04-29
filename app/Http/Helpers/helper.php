<?php

// use App\Models\Client;
use Carbon\Carbon;
// use App\Models\School;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\School;
use Illuminate\Validation\Rule;
use App\Models\SystemSetting;
use App\Models\Staff;
use App\Models\EmpAttendance;
use App\Models\SchoolAcademicCalendar;
use App\Models\StaffSchoolTimingSetting;
use App\Models\StaffLeaveSetting;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SubmitFeesReceipt;
use App\Models\Stopage;
use App\Models\PaymentModeHistory;
use App\Models\Feessetup;
use App\Models\ReportCardSetting;
use App\Models\ResultMark;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Illuminate\Support\Str;
use App\Models\SchoolClass;
use App\Models\ExamMark;
use App\Models\ClassSubjectAllotment;
use App\Http\Controllers\Auth\StudentController;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\RequestOptions;
use App\Models\ClassAssignment;
use App\Models\Exam;
use App\Models\StudentAttendance;
use App\Models\ExamType;
use App\Models\ClassSubjectAllocation;

use App\Models\FeeDiscountRequest;
use Illuminate\Http\UploadedFile;

function convertToTitleCase($input)
{
  // Use ucwords to capitalize each word
  $titleCase = ucwords(strtolower(str_replace('_', ' ', $input)));
  return $titleCase;
}
function convertToUpperCaseWithUnderscores($text)
{
    // Convert to uppercase and replace spaces with underscores
    return  strtolower(str_replace(' ', '_', $text));
}

function getCurrentClientName($path)
{
   // Extract client identifier from the path
   $segments = explode('/', $path);
   $client = getClientFromPathSegments($segments);
   return $client;
}
function getClientFromPathSegments($segments)
{
    if (isset($segments[0]) && $segments[0] === 'api') {
        $action2 = $segments[2] ?? '';
        if ($action2 === 'appLogin' || $action2 === 'appStudentLogin') {
            return $segments[1] ?? null;
        }

        // For all other cases like api/getClassesByCourse/{client}
        return $segments[2] ?? ($segments[1] ?? null);
    }

    if (isset($segments[0]) && $segments[0] === 'cron') {
        return null;
    }

    return $segments[0] ?? null;
}

function isSchoolExist($regno)
{
    $school = School::where('registration_no','=', $regno)->first();

    // Check if the school record is found
    if ($school) {
        // School record found, you can access its attributes
        return true;
    } else {
        // School record not found
       return false;
    }
}

function changeDB($schemaName) {

        DB::purge('mysql');
        \Config::set('database.connections.mysql.database', $schemaName);
}

function changeDBToBaseClient() {
    $schemaName = 'master_degree';
    changeDB($schemaName);
}

// function getCurrentDBName()
// {
//     return DB::connection()->getDatabaseName();
// }

function createNewClient($name,$email,$jobTitle,$contact1Password,$activeStatus='ACTIVE')
{

// Create a new user
$user = new User();
// Set other attributes
$user->name = $name;
$user->email = $email;
$user->job_title = 'ADMIN';
$user->active_status = $activeStatus; // Assuming you have the 'active_status' field
$user->password = $contact1Password;
// Save the user
$user->save();

}

function studentRule()
{
    $allowedGender       = ['M', 'F', 'O'];
    $allowedCategory     = ['GEN', 'SC', 'ST', 'OBC', 'EWS', 'OTH'];
    $allowedReligion     = ['HINDU', 'MUSLIM', 'CHRISTIAN', 'SIKHS', 'BODH', 'JAIN', 'OTH'];
    $allowedBloodGroup   = ['A', 'B', 'AB', 'O'];
    $allowedGroup        = ['GENERAL', 'STAFF', 'PHY_HAND', 'SIBLING'];
    $allowedMedium       = ['HINDI', 'ENGLISH'];
    $allowedSide         = ['MATH', 'BIO', 'SCIENCE', 'AGRICULTURE', 'HOME SCIENCE', 'ART', 'COMMERCE', 'BIO'];
    $allowedTransport    = ['YES', 'NO'];


    return   [
        'roll_no'         =>  [
            'nullable',
            'string'
        ],
        'admission_date'  => 'nullable|date_format:d-m-Y',
        'reg_id'          =>  [
            'nullable',
            'string'
        ],
        'first_name'       => 'required|string',
        'last_name'        => 'nullable|string',
        'middle_name'      => 'nullable|string',
        'full_name'        => 'required|string',
        'gender'           => [
            'required',
            'string',
            Rule::in($allowedGender), // Use the array of allowed data types
        ],
        'category'         => [
            'nullable',
            'string',
            Rule::in($allowedCategory), // Use the array of allowed data types
        ],
        'dob'              => 'nullable|date_format:d-m-Y',
        'religion'         => [
            'nullable',
            'string',
            Rule::in($allowedReligion), // Use the array of allowed data types
        ],
        'group'            =>  [
            'nullable',
            'string',
            Rule::in($allowedGroup), // Use the array of allowed data types
        ],
        'blood_group'       =>  [
            'nullable',
            'string',
            Rule::in($allowedBloodGroup), // Use the array of allowed data types
        ],
        'adhar_no'          => 'nullable|string',
        'father_adhar_no'   => 'nullable|string',
        'mother_adhar_no'   => 'nullable|string',
        'bord_reg_no'       => 'nullable|string',
        'address'           => 'nullable|string',
        'district'          => 'nullable|string',
        'state'             => 'nullable|string',
        'guar_name'         => 'nullable|string',
        'guar_contact'      => 'nullable|string',
        'guar_email'        => 'nullable|string',
        'father_name'       => 'nullable|string',
        'father_contact'    => 'nullable|string',
        'father_email'      => 'nullable|string',
        'mother_name'       => 'nullable|string',
        'class'             =>  [
            'required', // Required if either 'DW Data Type' or 'Data Type' is 'float'
            'string', // Must be an integer
            'in:PLAY_GROUP,NURSERY,KG,LKG,UKG,ONE,TWO,THREE,FOUR,FIVE,SIX,SEVEN,EIGHT,NINE,TEN,ELEVEN,TWELVE', // Must be one of the specified values
        ],
        'section'           => 'nullable|string',
        'side'              =>  [
            'nullable',
            'string',
            Rule::in($allowedSide), // Use the array of allowed data types
        ],
        'medium'            =>  [
            'nullable',
            'string',
            Rule::in($allowedMedium), // Use the array of allowed data types
        ],
        'transport'         =>  [
            'nullable',
            'string',
            Rule::in($allowedTransport), // Use the array of allowed data types
        ],
        'transport_pick_location' => 'nullable|string',
        'distance'                => 'nullable|string',
        'nationality'             => 'nullable|string',
        'active_status'           => 'nullable|string',
        'session'                 => 'nullable|string',
        'house_group'             => 'nullable|string',
        'prev_school'             => 'nullable|string',
        'prev_school_class'       => 'nullable|string',
        'tc'                      => 'nullable|string',
        'pin_code'                => 'nullable|string',
        'registration_type'       => 'nullable|string|in:REGULAR,PRIVATE',
        'sr_no'                   => 'nullable|string',
        'apar_status'             => 'nullable|string',
    ];
}

function staffRule()
{
    $allowedGender       = ['M', 'F', 'O'];
    $allowedCategory     = ['GEN', 'SC', 'ST', 'OBC', 'EWS', 'OTH'];
    $allowedReligion     = ['HINDU', 'MUSLIM', 'CHRISTIAN', 'SIKHS', 'BODH', 'JAIN','OTH'];
    $allowedPost         = ['TEACHER','ASSISTANT_TEACHER','PRINCIPAL','VICE_PRINCIPAL','ACADEMIC_COORDINATOR','ADMIN','OFFICE_MANAGER','ACCOUNTANT','DRIVER','OFFICE_BOY','MAINTENANCE_WORKER'];

    return   [
        'staff_id'         =>  [
            'required',
            'string'
        ],
        'joining_date'     => 'required',
        'first_name'       => 'required|string',
        'last_name'        => 'nullable|string',
        'middle_name'      => 'nullable|string',
        'father_name'      => 'nullable|string',
        'gender'           => [
                                'required',
                                'string',
                                Rule::in($allowedGender), // Use the array of allowed data types
                              ],
        'category'         => [
                                    'required',
                                    'string',
                                    Rule::in($allowedCategory), // Use the array of allowed data types
                              ],
        'dob'              => 'required',
        'religion'         => [
                                    'required',
                                    'string',
                                    Rule::in($allowedReligion), // Use the array of allowed data types
                              ],
        'nationality'      => 'required|string',
        'adhar_no'         => 'required|string',
        'address'          => 'required|string',
        'district'         => 'required|string',
        'state'            => 'required|string',
        'contact_no'       => 'required|string',
        'email'            => 'required|string',
        'post'             =>  [
                                    'nullable',
                                    'string',
                                    Rule::in($allowedPost), // Use the array of allowed data types
                                ],
        // 'high_school_year' => 'required|string',
        // 'high_school_board'=> 'required|string',
        // 'high_school_per'  => 'required|string',
        // 'inter_year'       => 'required|string',
        // 'inter_board'      => 'required|string',
        // 'inter_per'        => 'required|string',
        // 'ug_year'          => 'required|string',
        // 'ug_university'    => 'required|string',
        // 'ug_per'           => 'required|string',
        // 'pg_year'          => 'nullable|string',
        // 'pg_university'    => 'nullable|string',
        // 'pg_per'           => 'nullable|string',
        'extra_qualification' => 'nullable|string',
        'experience'       => 'nullable|string',
        'salary'           => 'nullable|string',
        'active_status'    => 'nullable|string|in:PENDING,PENDING_FOR_PRINCIPAL,PENDING_FOR_ADMIN,ACTIVE,INACTIVE',
        // 'bank_name'        => 'required|string',
        // 'bank_branch_name' => 'required|string',
        // 'bank_account_no'  => 'required|string',
        // 'bank_branch_ifsc_code' => 'required|string',
        'staff_pay_roll_type' => 'required|string|in:PAY_ON_ROLL,PAY_OFF_ROLL,DAILY,HOURLY',
        'staff_pay_roll_type' => 'nullable|string',

    ];
}


function staffAttendanceRule()
{
    return   [
        'ID'         =>  'required|string',
        'Time'       =>  'required|string',
    ];
}

function subjectRule()
{
    return   [
        'subject_name'         =>  'required|string',
        'stream'               =>  'required|string|in:NONE,MATH,BIO,SCIENCE,AGRICULTURE,HOME SCIENCE,ART,COMMERCE',
    ];
}

//fetch Next Student Id
function getMaxStudentId()
    {
         // Get the maximum id or null if there are no records
    $maxId = DB::table('students')->max('id');

    // Return 0 if $maxId is null
    return $maxId ?? 0;
    }

//fetch Next Student Id
function getMaxStaffId()
    {
        $maxId = DB::table('staff')->max('id');

        // Return 0 if $maxId is null
        return $maxId ?? 0;
    }
//create rollno using date year,month and date
function generateUniqueID($type = 'student',$school)
    {
        $currentDate = now();
        $year = $currentDate->format('y');
        $month = $currentDate->format('m');
        $day = $currentDate->format('d');

        // Get the next ID from the database table
        $nextId = $type === 'staff' ? getMaxStaffId() + 1 :  getMaxStudentId() + 1;

        // Concatenate the components to create the roll number
        // return  generateSortForm(getSchoolName($school)).$year . $month . $day . $nextId;
            // Concatenate the components to create the roll number
        return  generateSortForm(getSchoolShortName($school)) . $nextId;
    }

    function titleCase($string)
{
    // Convert the string to title case
    $titleCaseString = ucwords(str_replace('_', ' ', $string));

    // Handle specific exceptions like 'Master School'
    $exceptions = ['Master School'];
    foreach ($exceptions as $exception) {
        $titleCaseString = str_replace(ucwords($exception), $exception, $titleCaseString);
    }

    return $titleCaseString;
}
function generateAbbreviation($inputString)
{
    // Explode the string into an array using underscores as separators
    $words = explode('_', $inputString);

    // Take the first letter from each word
    $abbreviation = '';
    foreach ($words as $word) {
        $abbreviation .= strtoupper(substr($word, 0, 1));
    }

    return $abbreviation;
}
function customTitleCase($str) {
    // Remove underscores and convert to title case
    $titleCaseStr = ucwords(strtolower(str_replace('_', ' ', $str)));

    return $titleCaseStr;
}

function createSlug($inputString) {
    // Convert the string to uppercase
    $upperCaseString = strtoupper($inputString);

    // Replace spaces with underscores
    $snakeCaseString = str_replace(' ', '_', $upperCaseString);

    return $snakeCaseString;
}

function getCurrentSession()
{
    // Fetch the first record
    $firstSystemSetting = SystemSetting::first();

    if ($firstSystemSetting) {
        return $firstSystemSetting->current_session;
    } else {
        return null;
    }
}
function getSelectedSession()
{
      // Fetch the first record
    $firstSystemSetting = SystemSetting::first();
    if ($firstSystemSetting) {
        return $firstSystemSetting->current_selected_session;
    } else {
        return null;
    }
}
function getCurrentYear()
{
      // Fetch the first record
    $firstSystemSetting = SystemSetting::first();
    if ($firstSystemSetting) {
        return $firstSystemSetting->current_year;
    } else {
        return null;
    }
}

function getSystemSetting()
{
      // Fetch the first record
    $firstSystemSetting = SystemSetting::first();
    if ($firstSystemSetting) {
        return $firstSystemSetting;
    } else {
        return null;
    }
}

function getFullName($firstName = '', $middleName = '', $lastName = '') {
    // Convert each name part to title case
    $firstName = ucfirst(strtolower($firstName));
    $middleName = ucfirst(strtolower($middleName));
    $lastName = ucfirst(strtolower($lastName));

    // Concatenate the names with spaces
    $fullName = trim("$firstName $middleName $lastName");

    return $fullName;
}

function getMonths()
{
    for ($year = 2020; $year <= 2030; $year++) {
        for ($month = 1; $month <= 12; $month++) {
            $value = sprintf('%04d-%02d', $year, $month);
            $label = date('F Y', strtotime($value));

            $months[] = [
                'value' => $value,
                'label' => $label,
            ];
        }
    }
    return $months;
}

function getNoOfDaysInMonth($currentYear, $month)
{
        // Create a Carbon instance for the first day of the specified month
        $firstDayOfMonth                = Carbon::createFromDate(intval($currentYear), intval($month), 1);

        // Get the number of days in the specified month
        $numberOfDaysInMonth            = $firstDayOfMonth->daysInMonth;
        return $numberOfDaysInMonth;
}

// Add this function to your helper functions or a helper class
function getStatusBootstrapClass($status)
{
    switch ($status) {
        case 'Holiday':
            return 'bg-green';
        case 'Leave':
            return 'bg-red';
        case 'Working Day':
             return 'bg-blue-bar';
        case 'Sunday':
             return 'bg-dark-green';
        default:
            return null;
    }
}

//calculate Total Salary
//calculate Total Salary
// function getSalslip(
// $empid,
// $totalLeaveCount,
// $totalWorkingCount,
// $totalHolidayCount,
// $totalHalfDayCount,
// $totalFullDayCount,
// $selectedConsdFullLeave,
// $selectedConsdHalfLeave,
// $selectedCutFullLeave,
// $selectedCutHalfLeave,
// $month
// )
// {



//     // Fetch staff records where empid is a specific value and salary is not null
//     try{
//     $staffWithSalary      = Staff::where('staff_id', $empid)
//                             ->whereNotNull('salary')
//                             ->first();
//     $currentYear          = getCurrentYear();

//         // Create a Carbon instance for the first day of the specified month
//     $firstDayOfMonth                = Carbon::createFromDate(intval($currentYear), intval($month), 1);

//     // Get the number of days in the specified month
//     $numberOfDaysInMonth            = $firstDayOfMonth->daysInMonth;
//     $perdaySalay                    = ($staffWithSalary && $staffWithSalary->staff_pay_roll_type === 'DAILY') ? $staffWithSalary->salary : sprintf("%.10f",$staffWithSalary->salary / $numberOfDaysInMonth);

//     $fullDaySalary                  = intval($totalFullDayCount) * intval($perdaySalay);
//     //$halfDaySalary                = ($totalHalfDayCount/2)*$perdaySalay;
//     $totalConsiderableFullDaySal    = ($totalLeaveCount >= $selectedConsdFullLeave) ? ($selectedConsdFullLeave * $perdaySalay) : 0;
//     //$totalConsiderableHalfDaySal    = ($totalHalfDayCount >= $selectedConsdHalfLeave) ? ($selectedConsdHalfLeave/2)*$perdaySalay : 0;
//     $totalConsiderableHalfDaySal    = ($totalHalfDayCount >= $selectedConsdHalfLeave) ? ($selectedConsdHalfLeave)*$perdaySalay : 0;
//     $cutSalaryForPerHalfDay         = calculateCutSalary($perdaySalay,$selectedCutHalfLeave);
//     $cutSalaryForPerFullDay         = calculateCutSalary($perdaySalay,$selectedCutFullLeave);

//     $cutableFullLeaves              = $totalConsiderableFullDaySal;
//     $cutableHalfLeaves              = ($totalHalfDayCount - $selectedConsdHalfLeave);
//     $totalCutSalaryForHalfLeave     =  $cutableHalfLeaves >0 ? (($cutableHalfLeaves/2) * $perdaySalay) : 0;
//     $totalCutSalaryForFullLeave     = ($cutableFullLeaves * $cutSalaryForPerFullDay);

//     $fullDaySalary                  = $totalFullDayCount * $perdaySalay;


//     $totalSalary                    = ($fullDaySalary + $totalConsiderableFullDaySal + $totalConsiderableHalfDaySal) - ($totalCutSalaryForHalfLeave + $totalCutSalaryForFullLeave);
//     //  dd( $fullDaySalary , $totalConsiderableFullDaySal , $totalConsiderableHalfDaySal , $totalCutSalaryForHalfLeave ,$totalCutSalaryForFullLeave);



//     $salSlip                       = [
//                                         'perDaySalary'                   => $perdaySalay ,
//                                         'fullDaySalary'                  => $fullDaySalary,
//                                         'totalConsiderableFullDaySal'    => $totalConsiderableFullDaySal,
//                                         'totalConsiderableHalfDaySal'    => $totalConsiderableHalfDaySal,
//                                         'cutSalaryForPerHalfDay'         => $cutSalaryForPerHalfDay,
//                                         'cutSalaryForPerFullDay'         => $cutSalaryForPerFullDay,
//                                         'cutableFullLeaves'              => $cutableFullLeaves,
//                                         'cutableHalfLeaves'              => $cutableHalfLeaves,
//                                         'totalCutSalaryForFullLeave'     => $totalCutSalaryForFullLeave,
//                                         'totalCutSalaryForHalfLeave'     => $totalCutSalaryForHalfLeave,
//                                         'totalSalary'                    => $totalSalary
//                                     ];





//   return $salSlip ;
//                                 }catch(\Exception $e)
//                                 {
//                                     dd($e->getMessage());
//                                 }
// }


function getSalslip(
$empid,
$totalLeaveCount,
$totalWorkingCount,
$totalHolidayCount,
$totalHalfDayCount,
$totalFullDayCount,
$selectedConsdFullLeave,
$selectedConsdHalfLeave,
$selectedCutFullLeave,
$selectedCutHalfLeave,
$month
)
{

    // Fetch staff records where empid is a specific value and salary is not null
    try{
    $staffWithSalary      = Staff::where('staff_id', $empid)
                            ->whereNotNull('salary')
                            ->first();
    $currentYear          = getCurrentYear();

        // Create a Carbon instance for the first day of the specified month
    $firstDayOfMonth                = Carbon::createFromDate(intval($currentYear), intval($month), 1);

    // Get the number of days in the specified month
    $numberOfDaysInMonth            = $firstDayOfMonth->daysInMonth;
    $perdaySalay                    = ($staffWithSalary && $staffWithSalary->staff_pay_roll_type === 'DAILY') ? $staffWithSalary->salary : sprintf("%.10f",$staffWithSalary->salary / $numberOfDaysInMonth);

    $fullDaySalary                  = intval($totalFullDayCount) * intval($perdaySalay);

    //$halfDaySalary                = ($totalHalfDayCount/2)*$perdaySalay;
    $totalConsiderableFullDaySal    = ($totalLeaveCount >= $selectedConsdFullLeave) ? ($selectedConsdFullLeave * $perdaySalay) : 0;

    //$totalConsiderableHalfDaySal    = ($totalHalfDayCount >= $selectedConsdHalfLeave) ? ($selectedConsdHalfLeave/2)*$perdaySalay : 0;
    $totalConsiderableHalfDaySal    = ($totalHalfDayCount >= $selectedConsdHalfLeave) ? ($selectedConsdHalfLeave* $perdaySalay) : 0;

    $cutSalaryForPerHalfDay         = calculateCutSalary($perdaySalay,$selectedCutHalfLeave);
    $cutSalaryForPerFullDay         = calculateCutSalary($perdaySalay,$selectedCutFullLeave);

    $cutableFullLeaves              = $totalLeaveCount - $selectedConsdFullLeave;//$totalConsiderableFullDaySal;
    $cutableHalfLeaves              = ($totalHalfDayCount - $selectedConsdHalfLeave);
    $totalCutSalaryForHalfLeave     = $cutableHalfLeaves >0 ? ($cutableHalfLeaves * $cutSalaryForPerHalfDay) : 0;
    $totalCutSalaryForFullLeave     = $cutableFullLeaves > 0 ? ($cutableFullLeaves * $cutSalaryForPerFullDay) : 0;
    $fullDaySalary                  = $totalFullDayCount * $perdaySalay;
    $totalSalary                    = ($fullDaySalary + $totalConsiderableFullDaySal + $totalConsiderableHalfDaySal) - ($totalCutSalaryForHalfLeave + $totalCutSalaryForFullLeave);
    //  dd( $fullDaySalary , $totalConsiderableFullDaySal , $totalConsiderableHalfDaySal , $totalCutSalaryForHalfLeave ,$totalCutSalaryForFullLeave);
    $salSlip                       = [
                                        'perDaySalary'                   => $perdaySalay ,
                                        'fullDaySalary'                  => $fullDaySalary,
                                        'totalConsiderableFullDaySal'    => $totalConsiderableFullDaySal,
                                        'totalConsiderableHalfDaySal'    => $totalConsiderableHalfDaySal,
                                        'cutSalaryForPerHalfDay'         => $cutSalaryForPerHalfDay != 0 ? $cutSalaryForPerHalfDay : 0,
                                        'cutSalaryForPerFullDay'         => $cutSalaryForPerFullDay,
                                        'cutableFullLeaves'              => $cutableFullLeaves,
                                        'cutableHalfLeaves'              => $cutSalaryForPerHalfDay != 0 ? $cutableHalfLeaves : 0,
                                        'totalCutSalaryForFullLeave'     => $totalCutSalaryForFullLeave,
                                        'totalCutSalaryForHalfLeave'     => $cutSalaryForPerHalfDay != 0 ? $totalCutSalaryForHalfLeave : 0,
                                        'totalSalary'                    => $totalSalary
                                    ];

   return $salSlip ;
                                }catch(\Exception $e)
                                {
                                    dd($e->getMessage());
                                }
}
function calculateCutSalary($perdaysalary, $rule)
{
    switch ($rule) {
        case 'ONE':
            return $perdaysalary;
        case 'HALF':
            return $perdaysalary / 2;
        case 'ONE_AND_HALF':
            return $perdaysalary + ($perdaysalary / 2);
        case 'TWO':
            return $perdaysalary * 2;
        case 'NONE':
            return 0;
        default:
            // Handle other cases or throw an exception for invalid rules
            throw new InvalidArgumentException('Invalid rule: ' . $rule);
    }
}

// function calCulateSalarySheetForEmployee($data)
// {
//     $month   = intval($data['month']);
//     $sundays = getSundaysOfMonth(getCurrentYear() , $month);

//     if ($month < 1 || $month > 12) {
//         // Handle invalid month (e.g., return an error response)
//         return response()->json(['error' => 'Invalid month.']);
//     }
//     $uniqueDates = SchoolAcademicCalendar::getUniqueDatesForMonth($month);

//     // $attendance = EmpAttendance::select(
//     //     DB::raw('DATE(time) as date'),
//     //     DB::raw('DATE_FORMAT(MIN(time), "%h:%i %p") as intime'),
//     //     DB::raw('DATE_FORMAT(MAX(time), "%h:%i %p") as outtime'),
//     //     DB::raw('TIMEDIFF(MAX(time), MIN(time)) as duration')
//     // )
//     // ->where('empid', $data['empid'])
//     // ->whereMonth('time', $month)
//     // ->groupBy(DB::raw('DATE(time)'))
//     // ->get();
//     $uniqueDates = SchoolAcademicCalendar::getUniqueDatesForMonth($month);
//     $currentYear = getCurrentYear();
//     $attendance = EmpAttendance::select(
//         DB::raw('DATE(time) as date'),
//         DB::raw('DATE_FORMAT(MIN(time), "%h:%i %p") as intime'),
//         DB::raw('DATE_FORMAT(MAX(time), "%h:%i %p") as outtime'),
//         DB::raw('TIMEDIFF(MAX(time), MIN(time)) as duration'),
//         DB::raw('"Working Day" as status') // "W" for database dates
//     )
//     ->where('empid', $data['empid'])
//     ->whereMonth('time', $month)
//     ->whereYear('time', $currentYear)
//     ->whereNotIn(DB::raw('DATE(time)'), $uniqueDates->map->toDateString()->toArray())
//     ->groupBy(DB::raw('DATE(time)'))
//     ->get();

//     // Convert Carbon dates to strings for comparison
//     $uniqueDateStrings = $uniqueDates->map->toDateString()->toArray();


//     $year = $currentYear; // Replace with your desired year
//     // Create an array of expected dates for the given month and year
//     $expectedDates = [];
//     $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
//     for ($day = 1; $day <= $daysInMonth; $day++) {
//         $expectedDates[] = Carbon::createFromDate($year, $month, $day)->toDateString();
//     }



//     // Create a collection for unique dates with custom status
//     $uniqueDatesWithStatus = collect();

//     //For Sundays
//     foreach ($sundays as $sunday) {
//         $date = $sunday->toDateString();
//         $uniqueDatesWithStatus->push([
//             'date' => $date,
//             'intime' => '', // Blank intime
//             'outtime' => '', // Blank outtime
//             'duration' => '', // Blank duration
//             'status' => 'Sunday', // "H" for unique dates
//             'day_status' => ''
//         ]);

//           // Remove the matched date from the expectedDates array
//         $key = array_search($date, $expectedDates);
//         if ($key !== false) {
//             unset($expectedDates[$key]);
//         }
//     }



//     foreach ($uniqueDateStrings as $date) {
//         $uniqueDatesWithStatus->push([
//             'date' => $date,
//             'intime' => '', // Blank intime
//             'outtime' => '', // Blank outtime
//             'duration' => '', // Blank duration
//             'status' => 'Holiday', // "H" for unique dates
//             'day_status' => ''
//         ]);

//           // Remove the matched date from the expectedDates array
//         $key = array_search($date, $expectedDates);
//         if ($key !== false) {
//             unset($expectedDates[$key]);
//         }
//     }



//     foreach ($attendance as $obj) {
//         $timingSetting = new StaffSchoolTimingSetting;
//         $day_status    = $timingSetting->getTimeStatus($obj->date,$obj->intime, $obj->outtime);
//         $uniqueDatesWithStatus->push([
//             'date' => $obj->date,
//             'intime' => $obj->intime, // Blank intime
//             'outtime' => $obj->outtime, // Blank outtime
//             'duration' => $obj->duration, // Blank duration
//             'status' => $obj->status, // "H" for unique dates
//             'day_status' => $day_status
//         ]);
//         // Remove the matched date from the expectedDates array
//         $key = array_search($obj->date, $expectedDates);
//         if ($key !== false) {
//             unset($expectedDates[$key]);
//         }
//     }



//     // Add missing dates with "Leave" status to the collection
//     foreach ($expectedDates as $missingDate) {
//         $uniqueDatesWithStatus->push([
//             'date' => $missingDate,
//             'intime' => '', // Blank intime
//             'outtime' => '', // Blank outtime
//             'duration' => '', // Blank duration
//             'status' => 'Leave', // "Leave" for missing dates
//             'day_status' => ''
//         ]);
//     }


//   //Remove Duplicate Dates
//   $uniqueDatesWithStatus = $uniqueDatesWithStatus->reject(function ($item, $key) use ($uniqueDatesWithStatus) {
//         // Check if the current item is a 'Sunday' status
//         if ($item['status'] === 'Sunday') {
//             return false; // Keep 'Sunday' records
//         }

//         // Check for duplicates based on 'date' field
//         return $uniqueDatesWithStatus->where('date', $item['date'])->count() > 1;
//     });

//   // Sort the collection by the 'date' key after the loop
//   $uniqueDatesWithStatus = $uniqueDatesWithStatus->sortBy('date');

//   //dd($uniqueDatesWithStatus);

//   // Count the total rows with 'Leave' status
//   $totalLeaveCount   = $uniqueDatesWithStatus->where('status', 'Leave')->count();
//   // Count the total rows with 'Working' status
//   $totalWorkingCount = $uniqueDatesWithStatus->where('status', 'Working Day')->count();
//   // Count the total rows with 'Holiday' status
//   $totalHolidayCount = $uniqueDatesWithStatus->where('status', 'Holiday')->count();
//   // Count the total rows with 'Half Day' status
//   $totalHalfDayCount = $uniqueDatesWithStatus->where('day_status', 'Half')->count();
//   // Count the total rows with 'Full Day' status
//   $totalFullDayCount = $uniqueDatesWithStatus->where('day_status', 'Full')->count();

//   $totalSundayCount  = $uniqueDatesWithStatus->where('status', 'Sunday')->count();

//   $considrableLeav   = 0;

//   //dd($totalLeaveCount , $data['ConsdFullLeave']);
//              if($totalLeaveCount < $data['ConsdFullLeave'])
//              {
//                 $considrableLeav = $considrableLeav + intval($totalLeaveCount);
//              }

//              if($totalHalfDayCount < $data['ConsdHalfLeave'])
//              {
//                 $considrableLeav = $considrableLeav + intval($totalHalfDayCount);
//              }



//             $salSlip  = getSalslip(
//                                     $data['empid'],
//                                     intval( $totalLeaveCount ),
//                                     intval( $totalWorkingCount ),
//                                     intval( $totalHolidayCount ),
//                                     intval( $totalHalfDayCount ),
//                                     intval( $totalFullDayCount) + intval($totalSundayCount) + $considrableLeav + $totalHolidayCount,
//                                     intval( $data['ConsdFullLeave'] ),
//                                     intval( $data['ConsdHalfLeave'] ),
//                                     $data['full_day_cut_salary'] ,
//                                     $data['half_day_cut_salary'] ,
//                                     intval( $data['month'] )
//                                 );

//             $result  =[
//                 'attendance'              => $uniqueDatesWithStatus,
//                 'totalLeaveCount'         => $totalLeaveCount,
//                 'totalWorkingCount'       => $totalWorkingCount,
//                 'totalHolidayCount'       => $totalHolidayCount,
//                 'totalHalfDayCount'       => $totalHalfDayCount,
//                 'totalFullDayCount'       => $totalFullDayCount,
//                 'totalFullDayWithSunCount'=> intval( $totalFullDayCount) + intval($totalSundayCount),
//                 'salSlip'                 => $salSlip
//             ];

//         return $result;
// }
function calCulateSalarySheetForEmployee($data)
{
    $month   = intval($data['month']);
    $sundays = getSundaysOfMonth(getCurrentYear() , $month);

    if ($month < 1 || $month > 12) {
        // Handle invalid month (e.g., return an error response)
        return response()->json(['error' => 'Invalid month.']);
    }
    $uniqueDates = SchoolAcademicCalendar::getUniqueDatesForMonth($month);
    $currentYear = getCurrentYear();
    $attendance = EmpAttendance::select(
        DB::raw('DATE(time) as date'),
        DB::raw('DATE_FORMAT(MIN(time), "%h:%i %p") as intime'),
        DB::raw('DATE_FORMAT(MAX(time), "%h:%i %p") as outtime'),
        DB::raw('TIMEDIFF(MAX(time), MIN(time)) as duration'),
        DB::raw('"Working Day" as status') // "W" for database dates
    )
    ->where('empid', $data['empid'])
    ->whereMonth('time', $month)
    ->whereYear('time', $currentYear)
    ->whereNotIn(DB::raw('DATE(time)'), $uniqueDates->map->toDateString()->toArray())
    ->groupBy(DB::raw('DATE(time)'))
    ->get();

    // Convert Carbon dates to strings for comparison
    $uniqueDateStrings = $uniqueDates->map->toDateString()->toArray();


    $year = $currentYear; // Replace with your desired year
    // Create an array of expected dates for the given month and year
    $expectedDates = [];
    $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $expectedDates[] = Carbon::createFromDate($year, $month, $day)->toDateString();
    }

    // Create a collection for unique dates with custom status
    $uniqueDatesWithStatus = collect();

    //For Sundays
    foreach ($sundays as $sunday) {
        $date = $sunday->toDateString();
        $uniqueDatesWithStatus->push([
            'date' => $date,
            'intime' => '', // Blank intime
            'outtime' => '', // Blank outtime
            'duration' => '', // Blank duration
            'status' => 'Sunday', // "H" for unique dates
            'day_status' => ''
        ]);

          // Remove the matched date from the expectedDates array
        $key = array_search($date, $expectedDates);
        if ($key !== false) {
            unset($expectedDates[$key]);
        }
    }

    foreach ($uniqueDateStrings as $date) {
        $uniqueDatesWithStatus->push([
            'date' => $date,
            'intime' => '', // Blank intime
            'outtime' => '', // Blank outtime
            'duration' => '', // Blank duration
            'status' => 'Holiday', // "H" for unique dates
            'day_status' => ''
        ]);

          // Remove the matched date from the expectedDates array
        $key = array_search($date, $expectedDates);
        if ($key !== false) {
            unset($expectedDates[$key]);
        }
    }



    foreach ($attendance as $obj) {
        $timingSetting = new StaffSchoolTimingSetting;
        $day_status    = $timingSetting->getTimeStatus($obj->date,$obj->intime, $obj->outtime);
        $uniqueDatesWithStatus->push([
            'date' => $obj->date,
            'intime' => $obj->intime, // Blank intime
            'outtime' => $obj->outtime, // Blank outtime
            'duration' => $obj->duration, // Blank duration
            'status' => $obj->status, // "H" for unique dates
            'day_status' => $day_status
        ]);
        // Remove the matched date from the expectedDates array
        $key = array_search($obj->date, $expectedDates);
        if ($key !== false) {
            unset($expectedDates[$key]);
        }
    }

    // Add missing dates with "Leave" status to the collection
    foreach ($expectedDates as $missingDate) {
        $uniqueDatesWithStatus->push([
            'date' => $missingDate,
            'intime' => '', // Blank intime
            'outtime' => '', // Blank outtime
            'duration' => '', // Blank duration
            'status' => 'Leave', // "Leave" for missing dates
            'day_status' => ''
        ]);
    }


   //Remove Duplicate Dates
   $uniqueDatesWithStatus = $uniqueDatesWithStatus->reject(function ($item, $key) use ($uniqueDatesWithStatus) {
        // Check if the current item is a 'Sunday' status
        if ($item['status'] === 'Sunday') {
            return false; // Keep 'Sunday' records
        }

        // Check for duplicates based on 'date' field
        return $uniqueDatesWithStatus->where('date', $item['date'])->count() > 1;
    });

   // Sort the collection by the 'date' key after the loop
   $uniqueDatesWithStatus = $uniqueDatesWithStatus->sortBy('date');

   //dd($uniqueDatesWithStatus);

   // Count the total rows with 'Leave' status
   $totalLeaveCount   = $uniqueDatesWithStatus->where('status', 'Leave')->count();
   // Count the total rows with 'Working' status
   $totalWorkingCount = $uniqueDatesWithStatus->where('status', 'Working Day')->count();
   // Count the total rows with 'Holiday' status
   $totalHolidayCount = $uniqueDatesWithStatus->where('status', 'Holiday')->count();
   // Count the total rows with 'Half Day' status
   $totalHalfDayCount = $uniqueDatesWithStatus->where('day_status', 'Half')->count();
   // Count the total rows with 'Full Day' status
   $totalFullDayCount = $uniqueDatesWithStatus->where('day_status', 'Full')->count();

   $totalSundayCount  = $uniqueDatesWithStatus->where('status', 'Sunday')->count();

   $considrableLeav   = 0;

   //dd($totalLeaveCount , $data['ConsdFullLeave']);
             if($totalLeaveCount < $data['ConsdFullLeave'])
             {
                $considrableLeav = $considrableLeav + intval($totalLeaveCount);
             }

             if($totalHalfDayCount < $data['ConsdHalfLeave'])
             {
                $considrableLeav = $considrableLeav + intval($totalHalfDayCount);
             }



            $salSlip  = getSalslipAdvanced(
                                    $data['empid'],
                                    intval( $totalLeaveCount ),
                                    intval( $totalWorkingCount ),
                                    intval( $totalHolidayCount ),
                                    intval( $totalHalfDayCount ),
                                    intval( $totalFullDayCount) + intval($totalSundayCount) + $considrableLeav + $totalHolidayCount,
                                    intval( $data['ConsdFullLeave'] ),
                                    intval( $data['ConsdHalfLeave'] ),
                                    $data['full_day_cut_salary'] ,
                                    $data['half_day_cut_salary'] ,
                                    intval( $data['month'] )
                                );

            $result  =[
                'attendance'              => $uniqueDatesWithStatus,
                'totalLeaveCount'         => $totalLeaveCount,
                'totalWorkingCount'       => $totalWorkingCount,
                'totalHolidayCount'       => $totalHolidayCount,
                'totalHalfDayCount'       => $totalHalfDayCount,
                'totalFullDayCount'       => $totalFullDayCount,
                'totalFullDayWithSunCount'=> intval( $totalFullDayCount) + intval($totalSundayCount),
                'salSlip'                 => $salSlip
            ];

        return $result;
}
function generateSlug($string)
    {
        // Convert the string to uppercase and replace spaces with underscores
        $slug = strtoupper(str_replace([' ', '-'], ['-', '_'], $string));

        return $slug;
    }

function generateSortForm($string) {
    $sortForm = '';

    // Split the string into words
    $words = explode(' ', $string);

    // Loop through each word and extract the first character
    foreach ($words as $word) {
        $sortForm .= strtoupper(substr($word, 0, 1));
    }

    return $sortForm;
}
function getSchoolLogo($slug)
{
    changeDBToBaseClient();
    $school = School::where('slug', $slug)->first();
    changeDB($slug);
   return $school ? $school->logo : '';
}
function getSchoolName($slug)
{
    changeDBToBaseClient();
    $school = School::where('slug', $slug)->first();
    changeDB($slug);
   return $school ? $school->school_name : '';
}

function getSchoolShortName($slug)
{
    changeDBToBaseClient();
    $school = School::where('slug', $slug)->first();
    changeDB($slug);
   return $school ? $school->short_name : '';
}

function getSchoolInfo($slug)
{
    changeDBToBaseClient();
    $school = School::where('slug', $slug)->first();
    changeDB($slug);
    return $school;
}

function generateUniqueSlugForSubject($subjectName)
{
    // Generate the initial slug
    $slug = Str::slug($subjectName, '_');

    // Check if the slug already exists in the database
    $count = Subject::where('slug', $slug)->count();

    // If the slug already exists, append a number to it
    $suffix = 1;
    while ($count > 0) {
        $newSlug = strtoupper($slug . '_' . $suffix);
        $count = Subject::where('slug', $newSlug)->count();
        $suffix++;
    }

    // Return the unique slug
    return $newSlug ?? strtoupper($slug);
}

function getSundaysOfMonth($year, $month)
{
    $sundays = [];

    // Set the Carbon instance to the first day of the specified month and year
    $date = Carbon::createFromDate($year, $month, 1);

    // Loop through each day of the month
    while ($date->month == $month) {
        // Check if the current day is Sunday
        if ($date->dayOfWeek == Carbon::SUNDAY) {
            // Add the Sunday to the list
            $sundays[] = $date->copy();
        }

        // Move to the next day
        $date->addDay();
    }

    return $sundays;
}

function getFeesSetupsForStudent($student, $session , $month)
    {
        $studentStatus = getStudentFlag($student->admission_date, getCurrentSession());
        //dd($studentStatus,$student->medium,$student->side,$session,$month);
        return Feessetup::where('session', $session)
            ->whereIn('medium',['ALL',$student->medium])
            ->whereIn('student_type',['ALL',$studentStatus])
            ->whereIn('side',['ALL',$student->side])
            ->whereRaw("FIND_IN_SET(?, classes)", [$student->class])
            ->whereRaw("FIND_IN_SET(?, for_months)", [$month])
            ->get();
    }

function getTotalFeesSetupsForStudentForMonth($student, $session , $month, $group)
    {
        $feesColumn    = getFeesColumnName($group);
        $studentStatus = getStudentFlag($student->admission_date, getCurrentSession());

        return Feessetup::where('session', $session)
            ->whereIn('medium',['ALL',$student->medium])
            ->whereIn('student_type',['ALL',$studentStatus])
            ->whereIn('side',['ALL',$student->side])
            ->whereRaw("FIND_IN_SET(?, classes)", [$student->class])
            ->whereRaw("FIND_IN_SET(?, for_months)", [$month])
            ->sum($feesColumn);
    }
function getTotalFeesDiscountForStudentForMonth($session, $student ,$forMonth)
{

    return SubmitFeesReceipt::sumOfDiscountAmountForMonth($session,$forMonth,$student->roll_no);
}

function getFeesStructureForEachMonth($student,$session)
{
    $data    = [];
    // Retrieve the ACADEMIC_MONTHS constant
   $academicMonths = config('constants.ACADEMIC_MONTHS', []);
   //  dd($student->group);
   // Loop through the constant and do something with each month
   foreach ($academicMonths as $month) {
       $feesSetups                     = getFeesSetupsForStudent($student,$session,$month['value']);
       $feesSetupArray                 = $feesSetups->toArray();
       if( $student->transport ==='YES')
       {
       $feesSetupArray[]               = getTransportFeesSetup($student,$month['value']);
       }
       $feesDeailOfMonth               = appendSubmitFeesDetail($feesSetupArray,$student,$session,$month['value']);

       $forMonths      = [
           "fees_setup"   =>  $feesDeailOfMonth
       ];

       $data[$month['value']]  = $forMonths;
   }
   return $data;
}

function getFees($student, $feesSetup)
{
    try {
        if (!isset($student->group)) {
            throw new Exception('Student group not defined.');
        }

        $group = strtoupper($student->group) ;

       // $group = $feesSetup['fees_type'] == 'TUITION_FEES' ? strtoupper($student->group) : strtoupper('general');

        $feeMap = [
            'GENERAL' => 'general_fees',
            'STAFF' => 'staff_fees',
            'PHY_HAND' => 'phy_hand_fees',
            'SIBLING' => 'sibling_fees',
            'TUITION_FEES_FREE' => 'tuition_fees_free',
        ];

        if (!array_key_exists($group, $feeMap)) {
            throw new Exception("Invalid group type: {$group}");
        }

        $feeKey = $feeMap[$group];



        if (!isset($feesSetup[$feeKey])) {
            throw new Exception("Fee setup missing for key: {$feeKey}");
        }

        return $feesSetup[$feeKey];

    } catch (Exception $e) {
        // Log the error for debugging
        \Log::error('Error calculating fees: ' . $e->getMessage());

        // Option 1: return a default or null
        return 0; // or null

        // Option 2: rethrow if you want to handle it higher up
        // throw $e;
    }
}


function getFeesColumnName($group)
{
    switch($group)
    {
        case 'GENERAL' : return 'general_fees';
        break;
        case 'STAFF' :  return 'staff_fees';
        break;
        case 'PHY_HAND' : return 'phy_hand_fees';
        break;
        case 'SIBLING' : return 'sibling_fees';
        break;
        case 'TUITION_FEES_FREE':
        return 'tuition_fees_free';
        break;
    }
}

function getReceiptNo($client)
{
    // Generate the receipt number
    $nextId = PaymentModeHistory::max('id') + 1;
    $currentYear     = now()->year;
    $currentMonth    = now()->format('m');
    $currentDate     = now()->format('d');
    $currentSeconds  = now()->format('s');
    $receipt_no   =  generateSortForm(getSchoolName($client)). $currentYear . $currentMonth . $currentDate. $currentSeconds. $nextId;
    return $receipt_no;
}

function appendSubmitFeesDetail($feesSetupsOfAllMonth,$student,$session,$forMonth)
{

    $index = 0;
    foreach($feesSetupsOfAllMonth as $feesSetupsOfMonth)
    {

            $totalPaidAmount     = SubmitFeesReceipt::sumPaidAmountForFeesType($session, $feesSetupsOfMonth['slug'], $forMonth, $student->roll_no);
            $totalDiscountAmount = SubmitFeesReceipt::sumDiscountAmountForFeesType($session, $feesSetupsOfMonth['slug'], $forMonth, $student->roll_no);

            //Actual Fees Category Decition
            $actualFees                                         = getFees($student,$feesSetupsOfMonth);
            $pendingFees                                        = $actualFees - ($totalPaidAmount+$totalDiscountAmount);
            $feesSetupsOfAllMonth[$index]['actual_fees']        = $actualFees;
            $feesSetupsOfAllMonth[$index]['submit_fees']        = $totalPaidAmount;
            $feesSetupsOfAllMonth[$index]['discount']           = $totalDiscountAmount;
            $feesSetupsOfAllMonth[$index]['pending_fees']       = $pendingFees;
            $feesSetupsOfAllMonth[$index]['fees_submit_status'] = getFeesStatus($actualFees,$pendingFees);
            $index = $index + 1;
     }
  return $feesSetupsOfAllMonth;
}

function getFeesStatus($actualFees,$pendingFees)
{
    if($pendingFees == $actualFees  && $pendingFees!=0)
    {
        return 'PENDING';
    }
    else if($pendingFees == 0)
    {
        return 'PAID';
    }
    else
    {
        return 'PARTIALLY';
    }
}

//get Total Discount Fees For Month
function getTotalDiscountFeesForMonth($session,$student,$forMonth)
{
   return SubmitFeesReceipt::sumOfDiscountAmountForMonth($session,$forMonth, $student->roll_no);
}

function getTotalPaidTransportFeesForMonth($session,$student,$forMonth)
{
    return SubmitFeesReceipt::sumPaidAmountForTransport($session,$forMonth, $student->roll_no);
}
//get Total Paid Fees For Month
function getTotalPaidFeesForMonth($session,$student,$forMonth)
{
   return SubmitFeesReceipt::sumOfPaidAmountForMonth($session,$forMonth, $student->roll_no);
}
//get Total Paid Fees For Month
function getTotalPaidFeesForMonthWithoutTransport($session,$student,$forMonth)
{
   return SubmitFeesReceipt::sumOfPaidAmountForMonthWithoutTransport($session,$forMonth, $student->roll_no);
}

//get Total Due Fees For Month
function getTotalDueFeesForMonth($student,$forMonth)
{
    $transportFees      = $student->transport == 'YES' ? (getTransportFeesSetupForStudent($student)->charges ?? 0) : 0;
    $totalActualPayment = getTotalFeesSetupsForStudentForMonth($student, getSelectedSession() , $forMonth, $student->group);
    $totalPaidFees      = getTotalPaidFeesForMonth(getSelectedSession() ,$student,$forMonth);
    $totalDiscount      = getTotalDiscountFeesForMonth(getSelectedSession() ,$student,$forMonth);
    $totalDueAmount     = ($totalActualPayment+ intval($transportFees)) - ($totalPaidFees +  $totalDiscount);
   return $totalDueAmount;
}

//get Total Due Fees For Month
function getFeesSubmitStatusForMonth($student,$forMonth)
{
    $transportFees               = $student->transport == 'YES' ? (getTransportFeesSetupForStudent($student)->charges ?? 0) : 0;
    $paidTransportFees           = $student->transport == 'YES' ? (getTotalPaidTransportFeesForMonth(getSelectedSession() ,$student,$forMonth)) : 0;
    $totalActualPayment          = getTotalFeesSetupsForStudentForMonth($student, getSelectedSession() , $forMonth, $student->group) ;
    $totalPaidFees               = getTotalPaidFeesForMonthWithoutTransport(getSelectedSession() ,$student,$forMonth);
    $totalPaidTransportFees      = getTotalPaidTransportFeesForMonth(getSelectedSession() ,$student,$forMonth);
    $totalDiscount               = getTotalDiscountFeesForMonth(getSelectedSession() ,$student,$forMonth);
    $totalDueAmount              = ($totalActualPayment + $transportFees) - ($totalPaidFees +  $totalDiscount + $paidTransportFees);

    // if($forMonth == 7)
    // {
    //     dd($totalActualPayment , $transportFees , $totalPaidFees ,  $totalDiscount , $paidTransportFees);
    //    // dd($totalDueAmount ,$totalActualPayment ,($totalActualPayment + $transportFees) , ($totalPaidFees +  $totalDiscount + $paidTransportFees));
    // }

    if($totalDueAmount == ($totalActualPayment+$transportFees) && $totalDueAmount !=0 )
    {
        return 'PENDING';
    }
    else if($totalDueAmount == 0)
    {
        return 'PAID';
    }
    else
    {
        return 'PARTIALLY';
    }
}

function getTotalFeesSetupsForYear($student,$session)
{
    $total = 0;
   foreach(config('constants.ACADEMIC_MONTHS') as $month)
   {
    $total = $total + getTotalFeesSetupsForStudentForMonth($student, $session , $month['value'], $student->group) + getTransportFeesForStudent($student);
   }

   return $total;
}

function getTotalDiscountForSession($student,$session)
{
    return SubmitFeesReceipt::sumOfDiscountFeesForCurrentSession($session,$student->roll_no);
}

function getTotalPaidFeesForSession($student,$session)
{
    return SubmitFeesReceipt::sumOfPaidFeesForCurrentSession($session,$student->roll_no);
}

function getTotalBalanceForSession($student,$session)
{
    $totalFeesForSession     = getTotalFeesSetupsForYear($student,$session);
    $totalPaidFeesForSession = getTotalPaidFeesForSession($student,$session);
    $totalDiscountForSession = getTotalDiscountForSession($student,$session);
    return SubmitFeesReceipt::sumOfPaidFeesForCurrentSession($session,$student->roll_no);
}

function getTotalFeesSetupsForTillMonth($student,$session)
{
    $total = 0;
    $currentMonth = Carbon::now()->month;
    $givenMonth   =  $currentMonth;
   foreach(config('constants.ACADEMIC_MONTHS') as $month)
   {
    if ($month['value'] == $givenMonth) {
        $total = $total + getTotalFeesSetupsForStudentForMonth($student, $session , $month['value'], $student->group) + getTransportFeesForStudent($student);
        break;
    }
    else
    {
        $total = $total + getTotalFeesSetupsForStudentForMonth($student, $session , $month['value'], $student->group) + getTransportFeesForStudent($student);
    }
  }
   return $total;
}

function fetchStopagesWithVehicles()
{
    // Fetch stopages with their related vehicles based on routes
    $stopages = Stopage::with(['vehicles' => function ($query) {
        $query->select('vehicle_no');
    }])
    ->orderBy('route')
    ->orderBy('distance')
    ->get();

    return $stopages;
}

function getTransportFeesSetupForStudent($student, $session= '2025-2026')
{
    // Fetch stopages with their related vehicles based on routes
    $stopage = Stopage::where('route','=',$student->route)
                         ->where('session',$session)
                         ->where('stopage_name','=',$student->transport_pick_location)
                         ->first();
    //dd($stopage);

    return $stopage;
}

function getTransportFeesForStudent($student)
{
    $transportFees      = $student->transport == 'YES' ? (getTransportFeesSetupForStudent($student)->charges ?? 0) : 0;
    return $transportFees;
}
function getTransportFeesSetup($student,$forMonth)
{
        $stopage = getTransportFeesSetupForStudent($student);
            return [
                        "id" => null,
                        "classes" => null,
                        "slug" => "TRANSPORT",
                        "for_months" => $forMonth,
                        "medium" => "ALL",
                        "side" => "ALL",
                        "fees_name" => "Transport",
                        "general_fees" =>  $stopage->charges ?? 0,
                        "staff_fees" => $stopage->charges ?? 0,
                        "phy_hand_fees" => $stopage->charges ?? 0,
                        "sibling_fees" =>  $stopage->charges ?? 0,
                        "session" => getCurrentSession(),
                        "description" => "Transport",
                        "active_status" => "YES",
                        "allow_discount" => "YES",
                        "deleted_at" => null,
                        "actual_fees" => $stopage->charges ?? 0,
                        "fees_submit_status" => "PENDING"
            ]   ;
}

function getMonthName($month)
{
    $list = [
        ['value' => '4', 'label' => 'April'],
        ['value' => '5', 'label' => 'May'],
        ['value' => '6', 'label' => 'June'],
        ['value' => '7', 'label' => 'July'],
        ['value' => '8', 'label' => 'August'],
        ['value' => '9', 'label' => 'September'],
        ['value' => '10', 'label' => 'October'],
        ['value' => '11', 'label' => 'November'],
        ['value' => '12', 'label' => 'December'],
        ['value' => '1', 'label' => 'January'],
        ['value' => '2', 'label' => 'February'],
        ['value' => '3', 'label' => 'March'],
    ];

    $valueToFind = $month;
    $label = null;

    foreach ($list as $item) {
        if ($item['value'] == $valueToFind) {
            $label = $item['label'];
            break;
        }
    }

    return $label;
}

function getStudentFlag($admissionDate, $session)
{
    // Split the session into start and end years
    [$startYear, $endYear] = explode('-', $session);
    $startYear             = intval($startYear);
    $endYear               = intval($endYear);


    // Extracting the year from the admission date using Carbon
    $admissionYear = Carbon::parse($admissionDate)->year;
    //dd($admissionYear,$startYear, $endYear);
    // Check if the admission year is within the session range
    if ($admissionYear >= $startYear) {
        // If admission year is within the session range, return "NEW" flag
        return "NEW";
    } else {
        // If admission year is outside the session range, return "OLD" flag
        return "OLD";
    }
}

function getFeesSetupName($slug)
{
  return  Feessetup::getFeesNameFromSlug($slug);
}


function generateSlugForSubject($subjectName)
{
    // Generate the initial slug
    $slug = Str::slug($subjectName, '_');
    return $newSlug ?? strtoupper($slug);
}


function getOrganizedSubjects($header)
{
    // Assuming your array is named $data
$subjects = [];

// Find the index of "father" in the array
$fatherIndex = array_search('father', $header);

// Extract subjects after "father"
if ($fatherIndex !== false && $fatherIndex < count($header) - 1) {
    $subjects = array_slice($header, $fatherIndex + 1);
}


$organizedSubjects = [];

foreach ($subjects as $subject) {
    $prefix = strtok($subject, '_');
    $prefix = generateSlugForSubject($prefix);
    $organizedSubjects[$prefix][] = $subject;
}
 return $organizedSubjects;
}

function getClassWiseResult($class,$side,$roll_no)
{
    $records = ReportCardSetting::where(function ($query) use ($class) {
        $query->whereRaw("FIND_IN_SET('$class', classes)");
    })
    ->where('stream', $side)
    ->orderBy('sequence_no')
    ->get();

    $data  = [];

    foreach($records as $record)
    {
            $result      = ResultMark::where('roll_no','=',$roll_no)
                                        ->where('subject','=',$record->subject)
                                        ->first();
                                        // Convert the result to an array

            if(!$result)
            {
              dd($record->subject);
            }
            $data[]      = $result ? $result->toArray() : [];
    }
   return $data;
}

/**
 * Calculate percentage based on obtained marks and total marks.
 *
 * @param float $obtainedMarks
 * @param float $totalMarks
 * @return float
 */
    function calculatePercentage($obtainedMarks, $totalMarks)
{
    if ($totalMarks <= 0) {
        return 0;
    }

    return  number_format( ($obtainedMarks / $totalMarks) * 100 , 2);
}

function ordinalSuffix($number)
{
    if ($number % 100 >= 11 && $number % 100 <= 13) {
        return 'th';
    }
    switch ($number % 10) {
        case 1: return 'st';
        case 2: return 'nd';
        case 3: return 'rd';
        default: return 'th';
    }
}

function getChartForStudent2023_2024($chartData)
{


    $result    = transformResultData($chartData);
    $subjects  = getFirstFiveSubjects($chartData);
        return (new LarapexChart)->setTitle('Marks Comparison')
            ->setLabels($subjects)
            ->setDataset($result)
            ->setType('bar')
            ->setColors(['#4CAF50', '#2196F3', '#FFC107', '#FF5722'])
            ->setOptions([
                'plotOptions' => [
                    'bar' => [
                        'dataLabels' => [
                            'position' => 'top', // Adjust the position of data labels to stay on top of the bars
                        ],
                    ],
                ],
            ]); // Optional: Set custom colors for the bars
}


function getChartForStudent($allSubjects, $dataset)
{

    $allSubjects = array_map(function ($subject) {
        return slug_to_title_case($subject); // Convert SLUG_CASE to Title Case
    }, $allSubjects);
    // ðŸ”¥ **Step 3: Generate Bar Chart**
    return (new LarapexChart)->barChart()
    // ->setTitle('Marks Improvement Comparison')
    // ->setSubtitle('Comparison of student marks across exams')
    ->setXAxis($allSubjects) // Unique subjects (without "Total")
    ->setDataset($dataset) // Structured dataset (without "Total")
    ->setHeight(700) // Set the chart height
    ->setOptions([
        'title' => [
            'style' => [
                'fontSize' => '35px', // Set title font size
                'fontWeight' => 'bold',
                'color' => '#333'
            ]
        ],
        'subtitle' => [
            'style' => [
                'fontSize' => '25px', // Set subtitle font size
                'fontWeight' => 'normal',
                'color' => '#666'
            ]
        ],
        'dataLabels' => [
            'enabled' => true,
            'style' => [
                'colors' => ['#000000'],
                'fontSize' => '20px',
                'fontWeight' => 'bold'
            ],
            'offsetY' => -5
        ],
        'plotOptions' => [
            'bar' => [
                'dataLabels' => [
                    'position' => 'top'
                ]
            ]
        ]
    ]);

}


function transformResultData($inputArray)
{
    $data = [];

    // Loop through the first 5 elements of the input array
    for ($i = 0; $i < 5 && $i < count($inputArray); $i++) {
        $subject = $inputArray[$i]['subject'];

        // Extract marks data for each subject
        $marksData = [
            "UT-1/Internal" => $inputArray[$i]["ut_1_or_internal_1_marks"],
            "Term-1/External" => $inputArray[$i]["term_1_or_external_1_marks"],
            "UT-2/Internal" => $inputArray[$i]["ut_2_or_internal_2_marks"],
            "Term-2/External" => $inputArray[$i]["term_2_or_external_2_marks"]
        ];

        // Store marks data under the subject key in the $data array
        $data[$subject] = $marksData;
    }

    // Transform the result
    $result = transformResult($data);
    return $result;
}

function transformResult($data)
{
    $result = [];

    // Get the keys for mark types
    $markTypes = array_keys($data[array_key_first($data)]);

    // Loop through mark types
    foreach ($markTypes as $markType) {
        $dataPoints = [];

        // Loop through subjects and extract marks for each mark type
        foreach ($data as $subject => $marks) {
            $dataPoints[] = $marks[$markType];
        }

        // Add the data point to the result array
        $result[] = [
            'name' => $markType,
            'data' => $dataPoints
        ];
    }

    return $result;
}

function getFirstFiveSubjects($inputArray)
{
    $subjects = [];

    // Loop through the input array and extract subject names
    foreach ($inputArray as $data) {
        $subject = $data['subject'];
        // If the subject name is not already in the array, add it
        if (!in_array($subject, $subjects)) {
            $subjects[] = $subject;
        }
        // If we have collected names of 5 subjects, break out of the loop
        if (count($subjects) === 5) {
            break;
        }
    }

    return $subjects;
}

function calculateGrade($marks)
{
    if ($marks >= 75) {
        return 'A';
    } elseif ($marks >= 50 && $marks < 75) {
        return 'B';
    } elseif ($marks >= 35 && $marks < 50) {
        return 'C';
    } else {
        return 'D';
    }
}
function getSchoolAddress($slug)
{
    changeDBToBaseClient();
    $school = School::where('slug', $slug)->first();
    changeDB($slug);
    return $school->address.': '. $school->zip;
}
function getSchoolContact($slug)
{
    changeDBToBaseClient();
    $school = School::where('slug', $slug)->first();
    changeDB($slug);
    return 'Mobile: '.$school->mobile_no.', Email: '. $school->email;
}

function getSundaysOfCurrentSession($currentSessionStartDate , $currentSessionEndDate)
{
    $sundays = [];
    // Convert the string dates to Carbon instances
    $startDate = Carbon::parse($currentSessionStartDate);
    $endDate = Carbon::parse($currentSessionEndDate);

    // Set the Carbon instance to the start date
    $date = $startDate->copy();

    // Loop through each day between start and end dates
    while ($date->lte($endDate)) {
        // Check if the current day is Sunday
        if ($date->dayOfWeek == Carbon::SUNDAY) {
            // Add the Sunday to the list
            $sundays[] = $date->copy();
        }

        // Move to the next day
        $date->addDay();
    }
    return $sundays;
}
 function getCurrentSessionStartDate()
{
    // Fetch the first record
    $firstSystemSetting = SystemSetting::first();

    if ($firstSystemSetting) {
        return $firstSystemSetting->current_session_start_date;
    } else {
        return null;
    }
}
function getCurrentSessionEndDate()
{
    // Fetch the first record
    $firstSystemSetting = SystemSetting::first();

    if ($firstSystemSetting) {
        return $firstSystemSetting->current_session_end_date;
    } else {
        return null;
    }
}


//calculate Total Salary
function getSalslipAdvanced(
    $empid,
    $totalLeaveCount,
    $totalWorkingCount,
    $totalHolidayCount,
    $totalHalfDayCount,
    $totalFullDayCount,
    $selectedConsdFullLeave,
    $selectedConsdHalfLeave,
    $selectedCutFullLeave,
    $selectedCutHalfLeave,
    $month
    )
    {

        // Fetch staff records where empid is a specific value and salary is not null
        try{

        $staffWithSalary      = Staff::where('staff_id', $empid)
                                ->whereNotNull('salary')
                                ->first();
        $currentYear          = getCurrentYear();

            // Create a Carbon instance for the first day of the specified month
        $firstDayOfMonth                = Carbon::createFromDate(intval($currentYear), intval($month), 1);
        // Get the number of days in the specified month
        $numberOfDaysInMonth            = $firstDayOfMonth->daysInMonth;
        $perdaySalay                    = ($staffWithSalary && $staffWithSalary->staff_pay_roll_type === 'DAILY') ? $staffWithSalary->salary : sprintf("%.10f",$staffWithSalary->salary / $numberOfDaysInMonth);
        $considerableFullLeave          = ($totalLeaveCount >= $selectedConsdFullLeave) ? $selectedConsdFullLeave : $totalLeaveCount;//$totalConsiderableFullDaySal;
        $considrableHalfLeaves          = ($totalHalfDayCount >= $selectedConsdHalfLeave) ? $selectedConsdHalfLeave : $totalHalfDayCount;
        $totalConsiderableFullDaySal    = $considerableFullLeave * $perdaySalay;
        $totalConsiderableHalfDaySal    = $considrableHalfLeaves* $perdaySalay;
        $fullDaySalary                  = ($numberOfDaysInMonth - ($totalLeaveCount - $considerableFullLeave) - $considrableHalfLeaves - $totalHolidayCount) * $perdaySalay;
        $totalSalary                    =  ($numberOfDaysInMonth * $perdaySalay ) - (($totalLeaveCount-$considerableFullLeave) * $perdaySalay) - (($totalHalfDayCount-$considrableHalfLeaves) * ($perdaySalay /2));

        $salSlip                       = [
                                            'perDaySalary'                   => $perdaySalay ,
                                            'fullDaySalary'                  => $fullDaySalary,
                                            'totalConsiderableFullDaySal'    => $totalConsiderableFullDaySal,
                                            'totalConsiderableHalfDaySal'    => $totalConsiderableHalfDaySal,
                                            'cutSalaryForPerHalfDay'         => 0,
                                            'cutSalaryForPerFullDay'         => 0,
                                            'cutableFullLeaves'              => 0,
                                            'cutableHalfLeaves'              => 0,
                                            'totalCutSalaryForFullLeave'     => 0,
                                            'totalCutSalaryForHalfLeave'     => 0,
                                            'totalSalary'                    => $totalSalary
                                        ];

       return $salSlip ;
                                    }catch(\Exception $e)
                                    {
                                        dd($e->getMessage());
                                    }
    }

    //  function getFirstAndLastWordsString($string) {
    //     // Trim the string to remove any leading or trailing whitespace
    //     $string = trim($string);

    //     // Split the string into an array of words
    //     $words = explode(' ', $string);

    //     // Check if there are words in the array
    //     if (count($words) > 0) {
    //         // Get the first word
    //         $firstWord = $words[0];

    //         // Get the last word
    //         $lastWord = end($words);

    //         // Combine first and last words
    //         $result = $firstWord . ' ' . $lastWord;

    //         // Convert the result to Title Case
    //         return ucwords($result);
    //     }

    //     // Return an empty string if no words are found
    //     return '';
    // }


function getFirstAndLastWordsString($string) {
    // Trim and normalize spaces
    $string = trim(preg_replace('/\s+/', ' ', $string));

    // Split into words
    $words = explode(' ', $string);

    $count = count($words);

    if ($count === 0) {
        return '';
    }

    if ($count === 1) {
        // Only one word, return it as-is
        return ucwords($words[0]);
    }

    // More than one word → get first and last
    $firstWord = $words[0];
    $lastWord  = $words[$count - 1];

    return ucwords($firstWord . ' ' . $lastWord);
}



    function toTitleCase($string) {
        return ucwords(strtolower($string));
    }
function formatIndianCurrency($number) {
        // Format the number into Indian currency format
        $exploded = explode(".", $number);
        $decimals = isset($exploded[1]) ? $exploded[1] : '00';
        $number = $exploded[0];

        // Inserting commas in the right positions for Indian currency
        $last3 = substr($number, -3);
        $rest = substr($number, 0, -3);
        if (strlen($rest) > 0) {
            $rest = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest);
            $formatted = $rest . "," . $last3;
        } else {
            $formatted = $last3;
        }

        return $formatted . '.' . str_pad($decimals, 2, '0');
    }

    function getActiveMonths($months) {

        // Convert the string to an array of month numbers
        $monthsArray = explode(',', $months);

        // Map the numbers to their short month names
        $monthNames = array_map(function ($monthNumber) {
            return Carbon::create()->month($monthNumber)->shortMonthName; // Get the short name of the month
        }, $monthsArray);

        // Convert the array of month names back to a string
        $formattedMonths = implode(', ', $monthNames);

        // Print the result
       return $formattedMonths; // Output: Jan, Mar, Apr, Dec
    }


function checkFeesStatus($roll_no, $fees_type, $monthly_fee, $monthsString)
{
    // Convert the comma-separated string of months into an array
    $activeMonths = array_map('trim', explode(',', $monthsString));
    // Get the current month and previous month
    $currentMonth = date('n'); // Current month as a number (1-12)
    $previousMonth = ($currentMonth - 1) == 0 ? 12 : ($currentMonth - 1); // Previous month

    // Fetch submitted fees and their respective months
    $query = SubmitFeesReceipt::where('roll_no', $roll_no)
        ->where('session',getCurrentSession())
        ->where('fees_type', $fees_type)
        ->whereIn('fees_submit_status', ['PAID', 'PARTIALLY']);
    $months            =  $query->pluck('for_month')->toArray(); // Get only the for_month values
    $paidFees          = $query->pluck('paid_amount', 'for_month')->toArray();

    $totalPaidAmount   = $query->sum('paid_amount'); // Get only the for_month values
    $remainingMonths   = array_diff($activeMonths, $months);
    $unSubmittedMonths = unSubmittedFees($activeMonths,$months );
    $totalDueAmount    = (count($unSubmittedMonths) * $monthly_fee);

    $status = '';
    //dd(implode(',',$activeMonths),implode(',',$months),implode(',',$remainingMonths),$totalPaidAmount,$totalDueAmount,$status);
    return [
        "paid_months"      => count($months) == 0 ? '' : getActiveMonths(implode(',', $months)),
        "remaining_months" => implode(',',array_values($unSubmittedMonths)),
        "paid_amount"      => $totalPaidAmount,
        "due_amount"       => $totalDueAmount,
        'status'           => count($unSubmittedMonths) >= 2 ? 'Defaulter' : 'Regular',
        'paidFees'         => $paidFees
    ];
}

function unSubmittedFees($activeMonths, $submittedMonths)
{
    $currentMonth = Carbon::now()->month;
    $expectedMonths = [];
    foreach ($activeMonths as $month) {
        // If the session month comes before or is the same as the current month
        if (($month >= 4 && $month <= $currentMonth) || ($month < 4 && $currentMonth < 4)) {
            $expectedMonths[] = $month;
        }
    }
    $unsubmittedMonths = array_diff($expectedMonths, $submittedMonths);
    // 6. Convert numeric months to month names (optional)
    $monthNames = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'May',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Aug',
        9 => 'Sep',
        10 => 'Oct',
        11 => 'Nov',
        12 => 'Dec'
    ];
    $unsubmittedMonthNames = array_map(function ($month) use ($monthNames) {
        return $monthNames[$month];
    }, $unsubmittedMonths);
    return $unsubmittedMonthNames;
}
function createUniqueSlug($name, $model, $column = 'slug') {
    // Convert the name to uppercase, replace spaces with underscores, and remove special characters
    $slug = strtoupper(str_replace(' ', '_', $name));

    // Check if the slug exists in the database
    $slugExists = $model::where($column, $slug)->exists();

    // If slug exists, append a number and check again
    $counter = 1;
    $originalSlug = $slug;

    while ($slugExists) {
        // Append counter to slug
        $slug = $originalSlug . '_' . $counter;
        $slugExists = $model::where($column, $slug)->exists();
        $counter++;
    }

    return $slug;
}

function createTransportFeesSetup($session,$forMonth, $stopage)
{
            return [
                        "id" => null,
                        "classes" => null,
                        "slug" => "TRANSPORT",
                        "for_months" => $forMonth,
                        "medium" => "ALL",
                        "side" => "ALL",
                        "fees_name" => "Transport",
                        "general_fees" =>  $stopage->charges ?? 0,
                        "staff_fees" => $stopage->charges ?? 0,
                        "phy_hand_fees" => $stopage->charges ?? 0,
                        "sibling_fees" =>  $stopage->charges ?? 0,
                        "session" => $session,
                        "description" => "Transport",
                        "active_status" => "YES",
                        "allow_discount" => "YES",
                        "deleted_at" => null,
                        "actual_fees" => $stopage->charges ?? 0,
                        "fees_submit_status" => "PENDING",
                        "fees_type" => "TRANSPORT_FEES"
            ]   ;
}



function getClassSequence()
{
    $schoolClass = SchoolClass::orderBy('id')->pluck('id')->toArray();
    return $schoolClass;
}

function getClassName($classSlug)
{
    // dd($classSlug);
    $schoolClass = SchoolClass::where('class_slug', $classSlug)->first();

    return $schoolClass ? $schoolClass->class_name : null;
}


function getSchool($schoolSlug)
{
    changeDBToBaseClient();
    $school = School::where('slug', $schoolSlug)->first();
    changeDB($schoolSlug);
    return $school;
}

function getSchoolPrincipalSignature($slug)
{
    changeDBToBaseClient();
    $school = School::where('slug', $slug)->first();
    changeDB($slug);
   return $school ? $school->principal_sign : '';
}


function resizeAndCompressImage($image)
{
    // Get the image path and size
    $imagePath = $image->getRealPath();
    $imageSize = filesize($imagePath);

    // Set max size (100 KB in bytes)
    $maxSize = 102400; // 100 KB

    // If the image size is greater than the max size, resize it
    if ($imageSize > $maxSize) {
        // Resize the image
       resizeImage($imagePath, $maxSize);

        // After resizing, check the size again
        $imageSize = filesize($imagePath);

        // If image is still larger than 100 KB, compress it
        if ($imageSize > $maxSize) {
            compressImage($imagePath, $maxSize);
        }
    }

    // Return the processed image data
    return file_get_contents($imagePath);
}

// Resize the image to ensure it's under the max size (100 KB)
function resizeImage($imagePath, $maxSize)
{
    // Load the image using PHP's GD library
    $image = imagecreatefromstring(file_get_contents($imagePath));

    // Get the original dimensions of the image
    list($width, $height) = getimagesize($imagePath);

    // Calculate the scale ratio based on the max size
    $scaleRatio = sqrt($maxSize / filesize($imagePath));

    // Calculate new dimensions
    $newWidth = (int)($width * $scaleRatio);
    $newHeight = (int)($height * $scaleRatio);

    // Resize the image using GD's image scale function
    $newImage = imagescale($image, $newWidth, $newHeight);

    // Save the resized image back to the original path
    imagejpeg($newImage, $imagePath, 85); // 85 is the quality (you can tweak this value)
    imagedestroy($image);
    imagedestroy($newImage);
}

// Compress the image by lowering its quality if it's still above the max size
function compressImage($imagePath, $maxSize)
{
    // Load the image
    $image = imagecreatefromjpeg($imagePath);

    // Compress the image by lowering the quality
    imagejpeg($image, $imagePath, 75); // Quality set to 75, adjust if needed

    // Clean up
    imagedestroy($image);
}

function generateTempRollNo($class, $rollNumber)
{
    // Map class names to their prefixes
    $classPrefixes = [
        'PLAY_GROUP'=>'M-',
        'NURSERY'=>'N-',
        'KG'=>'K-',
        'ONE' => '01',
        'TWO' => '02',
        'THREE' => '03',
        'FOUR' => '04',
        'FIVE' => '05',
        'SIX' => '06',
        'SEVEN' => '07',
        'EIGHT' => '08',
        'NINE' => '09',
        'TEN' => '10',
        'ELEVEN' => '11',
        'TWELVE' => '12',

        // Add more classes if needed
    ];

    // Check if the class exists in the prefixes array
    if (array_key_exists(strtoupper($class), $classPrefixes)) {
        // Get the class prefix
        $prefix = $classPrefixes[strtoupper($class)];

        // Ensure roll number is at least 4 digits (padded with leading zeros if needed)
        $rollNo = str_pad($rollNumber, 4, '0', STR_PAD_LEFT);

        // Concatenate the prefix with the roll number to form a 6-digit tempRollNo
        $tempRollNo = $prefix . $rollNo;

        return $tempRollNo;
    } else {
        // Handle invalid class
        return "Invalid class";
    }
}

function getSchoolShowDueStatus($slug)
{
    changeDBToBaseClient();
    $school = School::where('slug', $slug)->first();
    changeDB($slug);
   return $school ? $school->show_fees_due : 'NO';
}

function getStudentRankings($class, $section)
{
    $marks = ExamMark::select(
            'roll_no',
            DB::raw('SUM(theory_obtain_marks + practical_obtain_marks) as total_marks')
        )
        ->where('class', $class)
        ->where('section', $section)
        ->groupBy('roll_no')
        ->orderByDesc('total_marks')
        ->get();

    // Assign ranks
    $ranked = $marks->map(function ($item, $index) {
        $item->rank = $index + 1;
        $item->student_name = optional($item->student)->name ?? 'N/A'; // assuming you have student() relationship
        return $item;
    });

    return $ranked;
}



function getStudentRankingsAsArray($class, $section)
{
    $marks = ExamMark::select(
            'roll_no',
            DB::raw('SUM(theory_obtain_marks + practical_obtain_marks) as total_marks')
        )
        ->where('class', $class)
        ->where('section', $section)
        ->groupBy('roll_no')
        ->orderByDesc('total_marks')
        ->get();

    // Build associative array: roll_no => rank
    $ranked = [];
    foreach ($marks as $index => $item) {
        $ranked[$item->roll_no] = $index + 1;
    }

    return $ranked;
}

 function getOrderedSubjects($class, $section, $stream = 'ALL', array $subjectsToReorder): array
{
    // Try exact stream match
    $allotment = ClassSubjectAllotment::whereJsonContains('classes', $class)
        ->where('section', $section)
        ->where('stream', $stream)
        ->first();

    // Fallback to stream = 'ALL'
    if (!$allotment) {
        $allotment = ClassSubjectAllotment::whereJsonContains('classes', $class)
            ->where('stream', 'ALL')
            ->first();
    }

    // Still no match? Return original subjects
    if (!$allotment || empty($allotment->subjects)) {
        return $subjectsToReorder;
    }

    // Decode subjects manually (since no cast)
    $storedSubjects = is_array($allotment->subjects)
        ? $allotment->subjects
        : json_decode($allotment->subjects, true);

    if (!is_array($storedSubjects)) {
        return $subjectsToReorder;
    }

    $ordered = array_filter($storedSubjects, fn($subject) => in_array($subject, $subjectsToReorder));

    return array_values($ordered);
}

function slug_to_title_case($slug)
{
    // Convert to lowercase and replace underscores with spaces
    return ucwords(str_replace('_', ' ', $slug));
}

function getSchoolPrimaryLogo($slug)
{
    changeDBToBaseClient();
    $school = School::where('slug', $slug)->first();
    changeDB($slug);
   return $school ? $school->primary_school_logo : '';
}

function getSchoolSeniorLogo($slug)
{
    changeDBToBaseClient();
    $school = School::where('slug', $slug)->first();
    changeDB($slug);
   return $school ? $school->senior_school_logo : '';
}

function getSchoolPrimarySchoolName($slug)
{
    changeDBToBaseClient();
    $school = School::where('slug', $slug)->first();
    changeDB($slug);
   return $school ? $school->primary_school_name : '';
}

function getSchoolSeniorSchoolName($slug)
{
    changeDBToBaseClient();
    $school = School::where('slug', $slug)->first();
    changeDB($slug);
   return $school ? $school->senior_school_name : '';
}

function getStudentBalanceFees(string $client, string $id): int
{
    changeDB($client);

    $student = Student::where('roll_no', $id)->firstOrFail(); // Ensure student exists
    $selectedSession = getSelectedSession();

    // Fetch monthly fee data
    $studentController = app(StudentController::class);
    $monthlyData = $studentController->getFeesStructureForEachMonthOptimize($student, $selectedSession);

    $masterPanelData = $monthlyData['master_panel'];

    // Calculate balance fees
    $totalFeesSetupTillMonth = $masterPanelData['totalFeesSetupTillCurrMonth'];
    $totalPaidFeesForSession = $masterPanelData['TotalPaidFeesForYear'];

    return max(0, $totalFeesSetupTillMonth - $totalPaidFeesForSession);
}

function getTotalDueFeesAccordingFeesRecp($receipt_no, $dueAmount, $prevFees)
{
   $totalDiscount = SubmitFeesReceipt::getTotalDiscountByReceiptNo($receipt_no);
  // dd("Hello",$totalDiscount);
   $netDueAmount  = $dueAmount - $totalDiscount;

   $balanceFees = $netDueAmount >= 0 ? ($netDueAmount+$prevFees) : (0+$prevFees);
   //dd($receipt_no, $dueAmount , $totalDiscount, $prevFees, $netDueAmount,$balanceFees);
    return $balanceFees <=0 ? 0 : $balanceFees;
}

function getTotalDueForRecp($rollNo, $dueAmount, $prevFees)
{
   $totalDiscount = SubmitFeesReceipt::where('session', getCurrentSession())
            ->where('roll_no', $rollNo)
            ->sum('discount');

   $netDueAmount  = $dueAmount - $totalDiscount;

   $balanceFees = $netDueAmount >= 0 ? ($netDueAmount+$prevFees) : (0+$prevFees);

    return $balanceFees <=0 ? 0 : $balanceFees;
}

    function splitFullName(string $fullName): array
    {
        // Trim and split the name by spaces
        $parts = preg_split('/\s+/', trim($fullName));

        $nameParts = [
            'first_name' => '',
            'middle_name' => '',
            'last_name' => '',
        ];

        $count = count($parts);

        if ($count === 1) {
            $nameParts['first_name'] = $parts[0];
        } elseif ($count === 2) {
            $nameParts['first_name'] = $parts[0];
            $nameParts['last_name'] = $parts[1];
        } else {
            $nameParts['first_name'] = array_shift($parts);
            $nameParts['last_name'] = array_pop($parts);
            $nameParts['middle_name'] = implode(' ', $parts);
        }

        return $nameParts;
    }

    function loadAttendance($date = null)
    {
        $date = $date ?? date('Y-m-d');
        $url = "http://13.127.130.186:90/php/config.php?date={$date}";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4); // 🚀 force IPv4

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
               dd(curl_error($ch));
            return [
                'status' => 'error',
                'message' => curl_error($ch),
            ];
        }

        curl_close($ch);
        dd($result);
        return json_decode($result, true);
    }

       function isStaffAlloted($staffId, $className, $section, $medium, $stream = 'All')
    {
        return ClassAssignment::where('staff_id', $staffId)
            ->where('class_name', $className)
            ->where('section', $section)
            ->where('medium', $medium)
            ->where('stream', $stream)
            ->exists();
    }


    function getSchoolLogoByClass($slug,$class)
{
   changeDBToBaseClient();

    $school = School::where('slug', $slug)->first();

    changeDB($slug);

    if (!$school) {
        return '';
    }
    // Senior classes
    $seniorClasses = ['SIX', 'SEVEN', 'EIGHT', 'NINE', 'TEN', 'ELEVEN', 'TWELVE'];

    if (in_array(strtoupper($class), $seniorClasses)) {
        return $school->senior_school_logo ?? $school->logo;
    }
    // Default to junior
    return $school->primary_school_logo ?? $school->logo;
}

function getSchoolNameByClass($slug, $class)
{
    changeDBToBaseClient();

    $school = School::where('slug', $slug)->first();

    changeDB($slug);

    if (!$school) {
        return '';
    }

    // Senior classes
    $seniorClasses = ['SIX', 'SEVEN', 'EIGHT', 'NINE', 'TEN', 'ELEVEN', 'TWELVE'];

    if (in_array(strtoupper($class), $seniorClasses)) {
        return $school->senior_school_name ?? $school->school_name;
    }

    // Default to junior
    return $school->primary_school_name ?? $school->school_name;
}

function getExamList($session, $class, $medium)
    {
            $examObj = Exam::where("session", $session)
            ->whereRaw("FIND_IN_SET(?, for_classes)", [$class])
            // ->when(strtoupper($medium) !== 'ALL', function ($q) use ($medium) {
            //     $q->where(function($sub) use ($medium) {
            //         $sub->where('medium', $medium)
            //             ->orWhere('medium', 'All');   // 👈 allow fallback to All
            //     });
            // })
            ->get();

            return $examObj;
    }

    function getClassSubjectList($class)
    {

           $classSubjects = ClassSubjectAllotment::whereJsonContains('classes', $class)->first();
            return $classSubjects;
    }

function getAllocatedSubjectsGrouped($class, $medium, $stream, $side)
{
    $query = ClassSubjectAllocation::where('class_slug', $class);

    // If student is 'English', they get 'English' AND 'ALL' subjects
    // If student is 'ALL', they usually get everything (or you can keep the check)

    // Handle Medium (Student medium matches OR DB is 'ALL')
    if (strtoupper($medium) !== 'ALL') {
        $query->whereIn('medium', [$medium, 'ALL']);
    }
    // Handle Stream (Student stream matches OR DB is 'ALL')
    if (strtoupper($stream) !== 'ALL') {
        $query->whereIn('stream', [$stream, 'ALL']);
    }

    // Handle Side (Student side matches OR DB is 'ALL')
    if (strtoupper($side) !== 'ALL') {
        $query->whereIn('side', [$side, 'ALL']);
    }

    return $query->with(['groupHeader'])
        ->orderBy('group_order', 'asc')
        ->orderBy('sort_order', 'asc')
        ->get()
        ->groupBy('group_slug')
        ->map(function ($groupItems) {
            $first = $groupItems->first();

            return [
                'group_slug' => $first->group_slug,
                'group_name' => $first->groupHeader
                                ? $first->groupHeader->subject_name
                                : ucwords(str_replace('_', ' ', $first->group_slug)),
                'subjects' => $groupItems->map(function ($item) {
                    return [
                        'subject_slug' => $item->subject_slug,
                        'subject_name' => $item->subject_name,
                        'sort_order'   => $item->sort_order
                    ];
                })->values()
            ];
        })->values();
}

function getAllocatedSubjectSlugsInArray($class, $medium, $stream, $side)
{
    $query = ClassSubjectAllocation::where('class_slug', $class);

    // Handle "ALL" eligibility
    if (strtoupper($medium) !== 'ALL') {
        $query->whereIn('medium', [$medium, 'ALL']);
    }
    if (strtoupper($stream) !== 'ALL') {
        $query->whereIn('stream', [$stream, 'ALL']);
    }
    if (strtoupper($side) !== 'ALL') {
        $query->whereIn('side', [$side, 'ALL']);
    }

    return $query->orderBy('sort_order', 'asc')
        ->pluck('subject_slug') // Grabs only the 'subject_slug' column
        ->unique()              // Removes duplicates if any
        ->values()              // Resets array keys
        ->toArray();            // Returns pure PHP array
}

//     function groupSubjects($classSubjects)
// {
//     $grouped = [];

//     foreach ($classSubjects as $sub) {

//         // Check multi-paper pattern: HINDI_I, ENGLISH_II, etc.
//         if (preg_match('/(.+)_([IVX]+)/', $sub, $m)) {

//             $base = $m[1];  // HINDI
//             $paper = $m[2]; // I, II, etc.

//             if (!isset($grouped[$base])) {
//                 $grouped[$base] = [
//                     'label'   => ucfirst(strtolower($base)),
//                     'parts'   => [],
//                     'headers' => [],
//                     'single'  => false
//                 ];
//             }

//             $grouped[$base]['parts'][] = $sub;
//             $grouped[$base]['headers'][] = strtoupper($base) . " " . $paper;

//         } else { // Single subject

//             $grouped[$sub] = [
//                 'label'   => ucfirst(strtolower($sub)),
//                 'parts'   => [$sub],
//                 'headers' => [],  // no sub headers
//                 'single'  => true // mark as single subject
//             ];
//         }
//     }

//     // Add TOTAL column only for multi-paper subjects
//     foreach ($grouped as $base => &$g) {
//         if (!$g['single']) {
//             $g['headers'][] = "TOTAL";
//         }
//     }

//     return $grouped;
// }

function groupSubjects($classSubjects)
{
    $grouped = [];

    foreach ($classSubjects as $sub) {

        // Detect multipaper like HINDI_I or ENGLISH_II
        if (preg_match('/(.+)_([IVX]+)/', $sub, $m)) {

            $base = $m[1];
            $paper = $m[2];

            if (!isset($grouped[$base])) {
                $grouped[$base] = [
                    'label'   => ucfirst(strtolower($base)),
                    'parts'   => [],
                    'headers' => [],
                    'single'  => false
                ];
            }

            $grouped[$base]['parts'][] = $sub;

            // Each paper needs THEORY / PRACTICAL / TOTAL
            $grouped[$base]['headers'][] = [
                'label' => strtoupper($base) . " " . $paper,
                'cols'  => 3  // T, P, O
            ];

        } else { // Single subject

            $grouped[$sub] = [
                'label'   => ucfirst(strtolower($sub)),
                'parts'   => [$sub],
                'headers' => [
                    [
                        'label' => strtoupper($sub),
                        'cols'  => 3
                    ]
                ],
                'single'  => true
            ];
        }
    }

    // For multipaper subjects append TOTAL column
    foreach ($grouped as $key => &$g) {
        if (!$g['single']) {
            $g['headers'][] = [
                'label' => "TOTAL",
                'cols'  => 1
            ];
        }
    }

    return $grouped;
}



function getClassSectionAttendanceSummary($date = null)
{
    $session = getCurrentSession();

    // Use today if no date passed
    $date = $date ? Carbon::parse($date) : Carbon::today();
    $startOfDay = $date->copy()->startOfDay();
    $endOfDay   = $date->copy()->endOfDay();

    // 1. Attendance for selected date + session
    $attendance = StudentAttendance::where('session', $session)
        ->whereBetween('created_at', [$startOfDay, $endOfDay])
        ->get()
        ->keyBy('roll_no');

    // 2. Fetch all students
    $students = Student::select('roll_no', 'class', 'section')->get();

    // 3. Get class_name and class_code mapping from SchoolClass
    $classInfo = SchoolClass::select('class_slug', 'class_name', 'class_code')
        ->get()
        ->keyBy('class_slug') // Assuming student.class matches class_slug
        ->map(function ($item) {
            return [
                'class_name' => $item->class_name,
                'class_code' => $item->class_code,
            ];
        })
        ->toArray();

    $result = [];

    foreach ($students as $student) {
        $key = $student->class . '-' . $student->section;

        if (!isset($result[$key])) {
            $mappedClassName = $classInfo[$student->class]['class_name'] ?? $student->class;
            $classCode = $classInfo[$student->class]['class_code'] ?? 999;

            $result[$key] = [
                'class'      => $student->class, // this is class_slug from student
                'class_name' => $mappedClassName, // human-readable class_name from SchoolClass
                'section'    => $student->section,
                'class_code' => $classCode,
                'present'    => 0,
                'absent'     => 0
            ];
        }

        if (isset($attendance[$student->roll_no])) {
            if ($attendance[$student->roll_no]->attendance_status == 1) {
                $result[$key]['present']++;
            } else {
                $result[$key]['absent']++;
            }
        } else {
            // No attendance record → absent
            $result[$key]['absent']++;
        }
    }

    // Convert to array and sort by class_code
    $final = array_values($result);
    usort($final, function ($a, $b) {
        return $a['class_code'] <=> $b['class_code'];
    });

    return $final;
}

function getTotalsByDate($date)
{
    // Get totals by category including discount
    $totalsByCategory = SubmitFeesReceipt::select(
            'fees_category',
            DB::raw('SUM(paid_amount) as total_paid'),
            DB::raw('SUM(discount) as total_discount')
        )
        ->whereDate('created_at', $date)
        ->groupBy('fees_category')
        ->get()
        ->toArray();

    // Calculate grand totals
    $grandTotalPaid = SubmitFeesReceipt::whereDate('created_at', $date)
        ->sum('paid_amount');

    $grandTotalDiscount = SubmitFeesReceipt::whereDate('created_at', $date)
        ->sum('discount');

    // Return structured array
    return [
        'by_category' => $totalsByCategory,
        'grand_total_paid' => $grandTotalPaid,
        'grand_total_discount' => $grandTotalDiscount,
    ];
}



//**********************************Fees Calculation By Roll No************************************/
function getStudentFeesByRollNo(
    $rollNo,
    array $feesType = ['ALL'],
    $fromDate = null,
    $toDate = null
) {
    // ===============================
    // 1. SESSION MONTH FILTER
    // ===============================
    $allowedMonths = [];
    if ($fromDate && $toDate) {
        $allowedMonths = getSessionMonthsFromDates($fromDate, $toDate);
    }

    // ===============================
    // 2. FETCH STUDENT + RECEIPTS
    // ===============================
    $student = Student::where('roll_no', $rollNo)
        ->with(['feesReceipts' => function ($q) use ($fromDate, $toDate, $feesType, $allowedMonths) {

            if ($fromDate) {
                $q->whereDate('date_of_submit', '>=', $fromDate);
            }

            if ($toDate) {
                $q->whereDate('date_of_submit', '<=', $toDate);
            }

            if (!in_array('ALL', $feesType)) {
                $q->whereIn('fees_category', $feesType);
            }

            // ✅ Month filter (APR → MAR)
            if (!empty($allowedMonths)) {
                $q->whereIn('for_month', $allowedMonths);
            }
        }])
        ->first();

    if (!$student) {
        return null;
    }

    // ===============================
    // 3. MONTHLY STRUCTURE
    // ===============================
    $months = ['jan','feb','mar','apr','may','jun','jul','aug','sep','oct','nov','dec'];

    $monthlyFees = array_fill_keys($months, []);
    $monthlyPaidTotal = array_fill_keys($months, 0);

    $studentTotalPaid = 0;
    $totalDiscount = 0;

    // ===============================
    // 4. PROCESS RECEIPTS
    // ===============================
    foreach ($student->feesReceipts as $receipt) {

        // Extra safety filter
        if (!empty($allowedMonths) && !in_array((int)$receipt->for_month, $allowedMonths)) {
            continue;
        }

        $studentTotalPaid += $receipt->paid_amount;
        $totalDiscount    += $receipt->discount;

        $receiptDetails = [
            'actual_fees'    => $receipt->actual_fees,
            'paid_amount'    => $receipt->paid_amount,
            'due_amount'     => $receipt->due_amount,
            'fees_category'  => $receipt->feesSetup
                ? $receipt->feesSetup->fees_name
                : convertToTitleCase($receipt->fees_category),
            'date_of_submit' => Carbon::parse($receipt->date_of_submit)->format('d/m/Y'),
            'discount'    => $receipt->discount,
        ];

        $monthKey = strtolower(Carbon::create()->month($receipt->for_month)->format('M'));

        $monthlyFees[$monthKey][] = $receiptDetails;
        $monthlyPaidTotal[$monthKey] += $receipt->paid_amount;
    }

    // ===============================
    // 5. TOTALS
    // ===============================
    $totalPaybleFees = getStudentFeesInfo(
        $student,
        $feesType,
        getCurrentSession(),
        $fromDate,
        $toDate
    );

    $totalBalance = $totalPaybleFees - ($studentTotalPaid + $totalDiscount);

    // ===============================
    // 6. RESPONSE
    // ===============================
    return [
        'roll_no'        => $student->roll_no,
        'name'           => getFullName(
            $student->first_name,
            $student->middle_name,
            $student->last_name
        ),
        'contact'        => $student->father_contact,
        'father_name'    => $student->father_name,
        'address'        => $student->address,
        'class'          => $student->schoolClass
                            ? $student->schoolClass->class_name . '-' . $student->section
                            : '',
        'pic'        => $student->pic,
        'gender'        => $student->gender,
        'last_reminder_date' => $student->last_reminder_date
                                    ? \Carbon\Carbon::parse($student->last_reminder_date)->format('d/m/Y')
                                    : null,

        'next_reminder_date' => $student->next_reminder_date
            ? \Carbon\Carbon::parse($student->next_reminder_date)->format('d/m/Y')
            : null,
        'lastRemark'        => $student->reminder_remark,

        'jan' => $monthlyFees['jan'],
        'feb' => $monthlyFees['feb'],
        'mar' => $monthlyFees['mar'],
        'apr' => $monthlyFees['apr'],
        'may' => $monthlyFees['may'],
        'jun' => $monthlyFees['jun'],
        'jul' => $monthlyFees['jul'],
        'aug' => $monthlyFees['aug'],
        'sep' => $monthlyFees['sep'],
        'oct' => $monthlyFees['oct'],
        'nov' => $monthlyFees['nov'],
        'dec' => $monthlyFees['dec'],

        'monthly_paid_total' => $monthlyPaidTotal,

        'total_paid'     => $studentTotalPaid,
        'total_discount' => $totalDiscount,
        'payble'         => $totalPaybleFees,
        'due_fees'       => $totalBalance,

        'status' => ($feesType == ['ALL'] || in_array('TUITION_FEES', $feesType))
            ? calculateStudentStatus(
                $student,
                $monthlyFees,
                Carbon::now()->month
            )
            : '',
    ];
}


 function getStudentFeesInfo($student, array $feesType = ['ALL'], $session,$fromDate,$toDate)
{
    $academicMonths = config('constants.ACADEMIC_MONTHS', []);
    $studentStatus  = getStudentFlag($student->admission_date, getCurrentSession());

    $feesSetups = Feessetup::where('session', $session)
        ->whereIn('medium', ['ALL', $student->medium])
        ->whereIn('student_type', ['ALL', $studentStatus])

        // ✅ Apply feesType filter ONLY if not ALL
        ->when(!in_array('ALL', $feesType), function ($query) use ($feesType) {
            $query->whereIn('fees_type', $feesType);
        })

        ->where(function ($query) use ($student, $academicMonths) {
            $query->where(function ($q) use ($academicMonths) {
                foreach ($academicMonths as $month) {
                    $q->orWhereRaw("FIND_IN_SET(?, for_months)", [$month['value']]);
                }
            })
            ->where(function ($q) use ($student) {
                $q->whereRaw("FIND_IN_SET(?, classes)", [$student->class]);
            });
        })
        ->get()
        ->toArray();

    /***************************************
     * TRANSPORT FEES HANDLING
     ***************************************/
    if (
        $student->transport === 'YES' &&
        (in_array('ALL', $feesType) || in_array('TRANSPORT_FEES', $feesType))
    ) {
        $stopage               = getTransportFeesSetupForStudent($student);
        $transportActiveMonths = $student->transport_active_months;
        $transportFeesSetup    = createTransportFeesSetup(
            $session,
            $transportActiveMonths,
            $stopage
        );

        if ($transportFeesSetup) {
            $feesSetups[] = $transportFeesSetup;
        }
    }

    /***************************************/
    $filterArray = filterFeesByCurrentSession($feesSetups);
    $fromMonth = 4;
    $toMonth   = 3;
    if ($fromDate && $toDate) {
        $fromMonth = Carbon::parse($fromDate)->month;   // 1–12
        $toMonth   = Carbon::parse($toDate)->month;
    }

    $totalPaybleFees = calculateTotalFeesFromToMonth(
        $filterArray,
        $student,
        $fromMonth,
        $toMonth
    );

    return $totalPaybleFees;
}


function calculateTotalFeesFromToMonth(
    $filterArray,
    $student,
    $fromMonth,
    $toMonth,
    $selectedFeeType = 'ALL'
) {
    if (!$fromMonth || !$toMonth) {
        return 0;
    }

    // Get session-based months
    $sessionMonths = getSessionMonthsBetween($fromMonth, $toMonth);

    $totalFeesForAll = 0;
    $totalFeesForSelected = 0;

    foreach ($filterArray as $setup) {

        $oneMonthFees = getFeesByStudentGroup($student, $setup);

        // Fee setup valid months
        $validMonths = array_map('intval', explode(',', $setup['for_months']));

        // Intersection
        $applicableMonths = array_intersect($validMonths, $sessionMonths);

        // Calculate total
        $totalFees = count($applicableMonths) * $oneMonthFees;

        if ($totalFees <= 0) {
            continue;
        }

        if ($selectedFeeType === 'ALL' || $setup['fees_name'] === $selectedFeeType) {

            if ($selectedFeeType === 'ALL') {
                $totalFeesForAll += $totalFees;
            } else {
                $totalFeesForSelected += $totalFees;
            }
        }
    }

    return $selectedFeeType === 'ALL'
        ? $totalFeesForAll
        : $totalFeesForSelected;
}

        function filterFeesByCurrentSession($feesArray)
    {
        // Define the school session as an ordered array (April to March)
        $schoolSessionMonths = [4, 5, 6, 7, 8, 9, 10, 11, 12, 1, 2, 3];

        // Get the current month
        $currentMonth = Carbon::now()->month;

        // Define an empty array to store filtered fees
        $filteredFees = [];

        // Create an array of applicable months up to the current month in the school session
        $applicableMonths = [];
        foreach ($schoolSessionMonths as $month) {
            $applicableMonths[] = $month;
            if ($month == $currentMonth) {
                break; // Stop adding months when we reach the current month
            }
        }

        // Loop through each fee setup
        foreach ($feesArray as $fee) {
            // Split the for_months string into an array of integers
            $forMonths = explode(',', $fee['for_months']);
            $forMonths = array_map('intval', $forMonths);

            // Check if any of the for_months are in the applicable months
            $isFeeApplicable = !empty(array_intersect($forMonths, $applicableMonths));

            // If the fee is applicable, add it to the filtered fees
            if ($isFeeApplicable) {
                $filteredFees[] = $fee;
            }
        }


        // Return the filtered array of fees
        return $filteredFees;
    }



    function calculateStudentStatus($student, $monthlyFees, $currentMonth , $forReprt = 'Show')
    {
        // School session months in order (April to March)
        $schoolSessionMonths = [4, 5, 6, 7, 8, 9, 10, 11, 12, 1, 2, 3];

        // Determine the months from April to the current month
        $applicableMonths = [];
        foreach ($schoolSessionMonths as $month) {
            $applicableMonths[] = $month;
            if ($month == $currentMonth) {
                break; // Stop adding months when we reach the current month
            }
        }

        $counter = 0;
        // Check if there are any unpaid months in the applicable months
        foreach ($applicableMonths as $month) {
            $monthKey = $forReprt === 'CSV' ? $month :  strtolower(Carbon::create()->month($month)->format('M')); // e.g., 'apr', 'may'

            // If no fees paid for the month, mark the student as defaulter
            if (empty($monthlyFees[$monthKey])) {
                $counter++;
            }
        }

        if ($counter >= 2)
            return 'Defaulter';
        else
            return 'Regular';
    }

  function getStudentTotalDiscountFees($student, $session)
    {

        // Using your model function
        $totalDiscount = SubmitFeesReceipt::sumOfDiscountFeesForCurrentSession($session, $student->roll_no);

        return $totalDiscount;
    }

    function getFeesByStudentGroup($student, $feesSetup)
{
    try {
        if (!isset($student->group)) {
            throw new Exception('Student group not defined.');
        }

       // $group = strtoupper($student->group) ;

       $group = $feesSetup['fees_type'] == 'TUITION_FEES' ? strtoupper($student->group) : strtoupper('general');

        $feeMap = [
            'GENERAL' => 'general_fees',
            'STAFF' => 'staff_fees',
            'PHY_HAND' => 'phy_hand_fees',
            'SIBLING' => 'sibling_fees',
            'TUITION_FEES_FREE' => 'tuition_fees_free',
        ];

        if (!array_key_exists($group, $feeMap)) {
            throw new Exception("Invalid group type: {$group}");
        }

        $feeKey = $feeMap[$group];



        if (!isset($feesSetup[$feeKey])) {
            throw new Exception("Fee setup missing for key: {$feeKey}");
        }

        return $feesSetup[$feeKey];

    } catch (Exception $e) {
        // Log the error for debugging
        \Log::error('Error calculating fees: ' . $e->getMessage());

        // Option 1: return a default or null
        return 0; // or null

        // Option 2: rethrow if you want to handle it higher up
        // throw $e;
    }
}


function getSubmitFeesFilterData($request, $client)
{
    $classSlug   = $request->classSlug;
    $section     = $request->section;
    $fromDate    = $request->fromDate;
    $toDate      = $request->toDate;
    $feesType    = $request->feesType ?? ['ALL'];
    $paymentMode = $request->paymentMode ?? ['ALL']; // New: filter by payment mode
    $session     = getCurrentSession();
    // Handle comma-separated feesType string
    if (is_string($feesType)) {
        $feesType = explode(',', $feesType);
    }

    if (is_string($paymentMode)) {
        $paymentMode = explode(',', $paymentMode);
    }

   //dd($classSlug,$section,$fromDate,$toDate,$feesType,$paymentMode,$session);
    // Base query
    $query = SubmitFeesReceipt::with(['student', 'submittedByUser', 'paymentHistory'])
        ->where('session',$session)
        ->when($classSlug && $classSlug !== 'ALL', function ($q) use ($classSlug) {
            $q->whereHas('student', function ($s) use ($classSlug) {
                $s->where('class', $classSlug);
            });
        })
        ->when($section && $section !== 'ALL', function ($q) use ($section) {
            $q->whereHas('student', function ($s) use ($section) {
                $s->where('section', $section);
            });
        })
        ->when($fromDate, function ($q) use ($fromDate) {
            $q->whereDate('date_of_submit', '>=', $fromDate);
        })
        ->when($toDate, function ($q) use ($toDate) {
            $q->whereDate('date_of_submit', '<=', $toDate);
        })
        ->when(!in_array('ALL', $feesType), function ($q) use ($feesType) {
            $q->whereIn('fees_category', $feesType);
        })
        ->when(!in_array('ALL', $paymentMode), function ($q) use ($paymentMode) {
            $q->whereHas('paymentHistory', function($p) use ($paymentMode) {
                $p->whereIn('payment_mode', $paymentMode);
            });
        })

       ->orderBy('date_of_submit', 'desc')
       ->orderBy('created_at', 'desc');
    $receipts = $query->get();



    // Group by receipt_no
    $grouped = $receipts->groupBy('receipt_no');

    $data = [];
    $totalPaid = 0;
    $totalDiscount = 0;

    foreach ($grouped as $receiptNo => $rows) {
        $row = $rows->first();
        $student = $row->student;
        if (!$student) continue;

        $receiptPaid = $rows->sum('paid_amount');
        $receiptDiscount = $rows->sum('discount');
        $receiptDue = max(0, ($rows->sum('actual_fees') - $receiptPaid - $receiptDiscount));

        // Get payment mode (single record per receipt)
        $payment = $row->paymentHistory->first();
        $paymentModeStr = '';
        if ($payment) {
            $paymentModeStr = $payment->payment_mode;
            if ($paymentModeStr === 'cheque') {
                $paymentModeStr .= " (Cheque No: $payment->cheque_number, Date: " . optional($payment->cheque_issue_date)->format('d-m-Y') . ")";
            } elseif ($paymentModeStr === 'upi') {
                $paymentModeStr .= " (Txn: $payment->upi_transaction_number, Date: " . optional($payment->upi_transaction_datetime)->format('d-m-Y H:i') . ")";
            }
        }

        // Build fees details HTML for this receipt
        $feesDetails = '';
        foreach ($rows as $r) {
            $feesDetails .= '<div>₹' . formatIndianCurrency($r->paid_amount) .
                ' (' . $r->fees_type . ')' .
                ' - Discount: ₹' . formatIndianCurrency($r->discount) .
                '<br><small>' . $r->date_of_submit->format('d-m-Y') . '</small></div>';
        }

        $data[] = [
            'receipt_no'     => $receiptNo,
            'roll_no'        => $row->roll_no,
            'name'           => $student->student_full_name ?? '',
            'father_name'    => $student->father_name ?? '',
            'class'          => $student->class ? getClassName($student->class) : '',
            'contact'        => $student->father_contact ?? '',
            'address'        => $student->address ?? '',
            'fees_details'   => $feesDetails,
            'total_paid'     => formatIndianCurrency($receiptPaid),
            'total_discount' => formatIndianCurrency($receiptDiscount),
            'due_fees'       => $receiptDue,
            'payment_mode'   => $paymentModeStr, // Added payment mode
            'submitted_by'   => $row->submittedByUser->name ?? '',
            'date_of_submit' => $row->date_of_submit->format('d-m-Y')
        ];

        $totalPaid += $receiptPaid;
        $totalDiscount += $receiptDiscount;
    }



    return [
        'data'           => $data,
        'totalPaid'      => formatIndianCurrency($totalPaid),
        'totalDiscount'  => formatIndianCurrency($totalDiscount),
        'totalFees'      => $totalPaid + $totalDiscount,
        'totalDueFees'   => collect($data)->sum('due_fees'),
    ];

}

function getSchoolPrincipalSignatureByClass($slug, $class)
{
     changeDBToBaseClient();

    $school = School::where('slug', $slug)->first();

    changeDB($slug);

    if (!$school) {
        return '';
    }
    // Senior classes
    $seniorClasses = ['SIX', 'SEVEN', 'EIGHT', 'NINE', 'TEN', 'ELEVEN', 'TWELVE'];

    if (in_array(strtoupper($class), $seniorClasses)) {
        return $school->principal_sign ?? $school->principal_sign;
    }
    // Default to junior
    return $school->primary_principal_sign ?? $school->principal_sign;

}


function uploadClientFile(
        string $client,
        string $folder,
        UploadedFile $file,
        string $fileName
    )
     {
    $processedImageData = resizeAndCompressImage($file); // Your image processing logic
    $school  = getSchool($client);
    // Define the relative storage path
    $relativePath = 'storage/' . $school->slug . '/'.$folder.'/';
    $fullPath = $relativePath . $fileName;

    // Check and create the directory if it doesn't exist
    if (!file_exists($relativePath)) {
        mkdir($relativePath, 0755, true);
    }
    // Save the file
    file_put_contents($fullPath, $processedImageData);
    // Save the path to the database
     return $fullPath;
}





/*********************************************************For  Custome  FeesReport******************************************/

function getSessionMonthsBetween($fromMonth, $toMonth)
{
    $sessionMonths = [4,5,6,7,8,9,10,11,12,1,2,3];

    $fromIndex = array_search($fromMonth, $sessionMonths);
    $toIndex   = array_search($toMonth, $sessionMonths);

    if ($fromIndex === false || $toIndex === false) {
        return [];
    }

    // Same year range
    if ($fromIndex <= $toIndex) {
        return array_slice($sessionMonths, $fromIndex, $toIndex - $fromIndex + 1);
    }

    // Cross-year range
    return array_merge(
        array_slice($sessionMonths, $fromIndex),
        array_slice($sessionMonths, 0, $toIndex + 1)
    );
}

function getSessionMonthsFromDates($fromDate, $toDate)
{
    if (!$fromDate || !$toDate) {
        return [];
    }

    $fromMonth = Carbon::parse($fromDate)->month;
    $toMonth   = Carbon::parse($toDate)->month;

    // Academic session: APR → MAR
    $sessionMonths = [4,5,6,7,8,9,10,11,12,1,2,3];

    $fromIndex = array_search($fromMonth, $sessionMonths);
    $toIndex   = array_search($toMonth, $sessionMonths);

    if ($fromIndex === false || $toIndex === false) {
        return [];
    }

    // Same year
    if ($fromIndex <= $toIndex) {
        return array_slice($sessionMonths, $fromIndex, $toIndex - $fromIndex + 1);
    }

    // Cross year (Nov → Feb)
    return array_merge(
        array_slice($sessionMonths, $fromIndex),
        array_slice($sessionMonths, 0, $toIndex + 1)
    );
}

function updateFeesStatusInStudentTable($rollNo, $session)
{

   $feesDetail = getStudentFeesByRollNo($rollNo,['ALL']);
   $transportFeesDetail = getStudentFeesByRollNo($rollNo,['TRANSPORT_FEES']);
    Student::where('roll_no', $rollNo)->update([
        'curr_session_paid_fees'    => $feesDetail['total_paid'],
        'curr_session_transport_paid_fees' => $transportFeesDetail['total_paid'],
        'curr_session_due_fees' => $feesDetail['due_fees'],
        'curr_session_transport_due_fees' => $transportFeesDetail['due_fees'],
        'curr_session_total_discount'=>$feesDetail['total_discount'],
        'curr_session_transport_discount'=>  $transportFeesDetail['total_discount'],

    ]);
}


function getExamTypeOptions()
    {
        return ExamType::select('exam_slug as value', 'exam_name as label')
            ->get()
            ->toArray();
    }


function getFeesSlug($feesName, $session)
{
    // 1. Create the base slug (this handles special characters and replaces spaces with '-')
    $baseSlug = \Str::slug($feesName . '-' . $session);

    // 2. Replace hyphens with underscores and convert to UPPERCASE
    // Example: "admission-fee-2026-27" becomes "ADMISSION_FEE_2026_27"
    $baseSlug = strtoupper(str_replace('-', '_', $baseSlug));

    $slug = $baseSlug;
    $counter = 1;

    // 3. Check database for existing slug
    while (Feessetup::where('slug', $slug)->exists()) {
        // Appends _1, _2, etc., in uppercase
        $slug = $baseSlug . '_' . $counter;
        $counter++;
    }

    return $slug;
}

function getStudentFeesSetups($student, $session, $month = null)
{
    $studentStatus = getStudentFlag($student->admission_date, $session);

    // Default to 'ALL' for safety, or use student specific values
    $stream = $student->stream ?: 'ALL';
    $board = $student->board ?: 'ALL';

    $query = Feessetup::where('session', $session)
        ->whereIn('medium', ['ALL', $student->medium])
        ->whereIn('student_type', ['ALL', $studentStatus])
        ->whereIn('side', ['ALL', $student->side])
        ->whereIn('stream', ['ALL', $stream])
        ->whereIn('board', ['ALL', $board])
        ->whereRaw("FIND_IN_SET(?, classes)", [$student->class]);

    // Apply month filter only if a month is passed
    if ($month !== null) {
        $query->whereRaw("FIND_IN_SET(?, for_months)", [$month]);
    }

    return $query->get();
}




function getApprovedDiscountAmount($rollNo, $session, $month = "ALL", $feesSlug = "ALL", $tillMonth = "ALL")
{

    /*

    Goal	                                Call Example	                                                       Resulting Range
  Full Year Total	                getApprovedDiscountAmount($roll, $sess)	                              April to March (12 months)
  Only month of May	                getApprovedDiscountAmount($roll, $sess, 5)	                                Only May
  Total from April TILL  June	    getApprovedDiscountAmount($roll, $sess, 'ALL', 'ALL', 6)          	    April, May, June
  Specific Fee TILL August	        getApprovedDiscountAmount($roll, $sess, 'ALL', 'TUITION', 8)	    April to Aug (Tuition only)


    */


    // 1. Define Academic Sequence (April to March)
    $academicSequence = [4, 5, 6, 7, 8, 9, 10, 11, 12, 1, 2, 3];

    $query = \App\Models\FeeDiscountRequest::where('roll_no', $rollNo)
        ->where('session', $session)
        ->where('admin_approved_status', 'APPROVED');

    if ($feesSlug !== "ALL") {
        $query->where('fees_slug', $feesSlug);
    }

    $discounts = $query->get();
    if ($discounts->isEmpty()) return 0;

    // 2. Logic to determine Target Months
    $targetMonths = [];

    if ($tillMonth !== "ALL") {
        // SCENARIO: Calculate from April up to the $tillMonth
        $currentIndex = array_search((int)$tillMonth, $academicSequence);
        if ($currentIndex === false) return 0;
        $targetMonths = array_slice($academicSequence, 0, $currentIndex + 1);
    } elseif ($month === "ALL") {
        // SCENARIO: Calculate for the entire year
        $targetMonths = $academicSequence;
    } else {
        // SCENARIO: Calculate for one specific month only
        $targetMonths = [(int)$month];
    }

    // 3. Calculation Logic
    return $discounts->sum(function ($record) use ($targetMonths) {
        $activeMonths = array_map('intval', (array)$record->active_months);
        $searchMonths = array_map('intval', $targetMonths);

        // Find how many months in our target range are covered by this discount
        $matches = array_intersect($searchMonths, $activeMonths);

        return (float)$record->discount_amount * count($matches);
    });
}

function getClassYear($classID)
{
    $classObj = SchoolClass::where('id',$classID)->first();
    return $classObj->year;
}


?>
