<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\School;
use Illuminate\Http\Request;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentAttendance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Staff;
use Illuminate\Support\Facades\File;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Auth\StudentController;
use App\Models\StaffSchoolTimingSetting;
use App\Models\SchoolAcademicCalendar;
use App\Models\EmpAttendance;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\ApplyLeaveForStaff;
use App\Models\Subject;
use App\Models\Exam;
use App\Models\ExamSubjectSetting;
use App\Models\StudentMarksheet;
use App\Models\ExamMark;
use App\Models\Timetable;
use App\Models\TeachersSubjectCourseStatus;
use League\Config\Exception\ValidationException;
use App\Http\Controllers\Reports\ReportController;
use App\Models\LocationTracker;
use App\Models\Homework;
use App\Models\FeeType;
use App\Models\TransportStudentAttendance;
use App\Models\ClassSubjectAllocation;

use Illuminate\Http\Response;

class SchoolController extends Controller
{


    public function getSchoolList(Request $reques)
    {

        changeDB('master_school');
          $schools = School::select(
            'logo',
            'school_status',
            'school_name',
            'slug',
            'address',
            'registration_no',
            'city',
            'state',
            'zip',
            'email',
            'mobile_no',
            'fax_no',
            'school_code',
            'short_name'
        )->get();

        // Check if schools exist
        if ($schools->isEmpty()) {
            return response()->json(['message' => 'fail'], 404);
        }


        return response()->json([
            'message' => 'scuccess',
            'schools' => $schools
        ], 200);
    }

    public function appLogin($client, Request $request)
    {
        changeDB($client);
        $credentials = $request->only('email', 'password');
    
        if (Auth::attempt($credentials)) {
            // Authentication successful
            $user = auth()->user();
            $staff = $user->staff;
            if($staff->can_access_app == 'YES')
            {
            // Retrieve device information from the request
            $deviceId = $request->input('device_id') ?? null;
            $osType = $request->input('os_type') ?? null;
            $osVersion = $request->input('os_version') ?? null;
            $appVersion = $request->input('app_version') ?? null;
            $deviceModel = $request->input('device_model') ?? null;
            $manufacturer = $request->input('manufacturer') ?? null;
            $firebase_token = $request->input('firebase_token') ?? null;
            // Update user with device information
            $user->update([
                'device_id' => $deviceId,
                'os_type' => $osType,
                'os_version' => $osVersion,
                'app_version' => $appVersion,
                'device_model' => $deviceModel,
                'manufacturer' => $manufacturer,
                'firebase_token' => $firebase_token
            ]);
    
            return response()->json(['message' => 'Authenticated', 'staff' => $staff ?? null,'client'=>$client], 200);
            }
            else
            {
                return response()->json(['message' => 'You are not authorized to log in. Kindly contact the school administration for further assistance.'], 401);
            }
        }
    
        return response()->json(['message' => 'Invalid credentials'], 401);
    }
    
     public function appLoginWithAadhar($client, Request $request)
    {
        changeDB($client);
        $credentials = $request->only('aadhar_no', 'password');
        //dd( $request->input('aadhar_no'),$request->input('password'));

        if (Auth::attempt($credentials)) {

            // Authentication successful
            $userType = $request->input('user_type') ?? null;
            $user = auth()->user();
            $students = Student::where('father_adhar_no',auth()->user()->aadhar_no)->get();

            // Retrieve device information from the request
            $deviceId = $request->input('device_id') ?? null;
            $osType = $request->input('os_type') ?? null;
            $osVersion = $request->input('os_version') ?? null;
            $appVersion = $request->input('app_version') ?? null;
            $deviceModel = $request->input('device_model') ?? null;
            $manufacturer = $request->input('manufacturer') ?? null;
            $firebase_token = $request->input('firebase_token') ?? null;
            // Update user with device information
            $user->update([
                'device_id' => $deviceId,
                'os_type' => $osType,
                'os_version' => $osVersion,
                'app_version' => $appVersion,
                'device_model' => $deviceModel,
                'manufacturer' => $manufacturer,
                'firebase_token' => $firebase_token
            ]);

            return response()->json(['message' => 'Authenticated', 'students' => $students ?? null,'client'=>$client], 200);
        }

        return response()->json(['message' => 'Invalid credentials'], 401);
    }
    
  


    //  public function studentList($client, Request $request)
    // {
    //     changeDB($client);
    //     $class   = $request->input('class');
    //     $section = $request->input('section', 'A');

    //     // Fetch students based on class and section
    //     $students = Student::where('class', $class)
    //                         ->where('section', $section)
    //                         ->get();

    //     // Check if students exist
    //     if ($students->isEmpty()) {
    //         return response()->json(['message' => 'fail'], 404);
    //     }

    //     // Add additional attribute to each student
    //     $students = $students->map(function ($student) {
    //         // Add a new attribute, e.g., 'full_name'
    //         $student->full_name = getFullName($student->first_name,$student->middle_name,$student->last_name);

    //         // You can add more attributes here as needed
    //         // $student->additional_attribute = 'some_value';

    //         return $student;
    //     });

    //     return response()->json([
    //         'message' => 'success',
    //         'students' => $students
    //     ], 200);
    // }

public function studentList($client, Request $request)
{
    changeDB($client);
    $class   = $request->input('class');
    $section = $request->input('section');
    $session = $request->input('session');
    $medium  = $request->input('medium');
    $stream  = $request->input('stream');
    $side    = $request->input('side');

    $query = Student::where('class', $class);

    if ($session && $session !== 'ALL') {
        $query->where('session', $session);
    }
    
    if ($section && $section !== 'ALL') {
        $query->where('section', $section);
    }

    if ($medium && $medium !== 'ALL') {
        $query->where('medium', $medium);
    }

    if ($stream && $stream !== 'ALL') {
        $query->where('stream', $stream);
    }

    if ($side && $side !== 'ALL') {
        $query->where('side', $side);
    }

    $students = $query->get();

    // Check if students exist
    if ($students->isEmpty()) {
        return response()->json(['message' => 'fail'], 404);
    }

    // Add the full_name attribute to each student and sort by full_name
    $students = $students->map(function ($student) {
        $student->full_name = getFullName($student->first_name, $student->middle_name, $student->last_name);
        return $student;
    })->sortBy('full_name');

    // Return the sorted list of students
    return response()->json([
        'message' => 'success',
        'students' => $students->values() // Ensure the sorted collection is re-indexed
    ], 200);
}

    public function classList(Request $request,$client)
    {

      
        changeDB($client);

        $classes = SchoolClass::select('class_name', 'class_slug')->get();

        // Check if schools exist
        if ($classes->isEmpty()) {
            return response()->json(['message' => 'fail'], 404);
        }


        return response()->json([
            'message' => 'scuccess',
            'classes' => $classes
        ], 200);
    }
    
        public function appSubmitAttendance(Request $request,$client)
    {

        changeDB($client);
        // Validate the incoming request data
        
        $request->validate([
            'roll_numbers' => 'required|array',
            'roll_numbers.*' => 'required|string', // Each roll number should be a string
        ]);

        // Extract the roll numbers from the request
        $rollNumbers = $request->input('roll_numbers');

        // Process the attendance submission
        foreach ($rollNumbers as $rollNumber) {
            // Create a new instance of the StudentAttendance model
            $attendance = new StudentAttendance();
            $student = Student::where('roll_no', $rollNumber)->first();
          
            // Fill the model with the roll number and set the attendance status (you can modify this logic as per your requirement)
            $attendance->fill([
                'roll_no' => $rollNumber,
                'name'    => getFullName($student->first_name, $student->middle_name, $student->last_name),
                'class'   => $student->schoolClass->class_name,
                'section' => $student->section,
                'attendance_status' => true // You can set this dynamically based on your business logic
            ]);

            // Save the attendance record
            $attendance->save();
        }
          
        // Return a success response
        //return response()->json(['message' => 'Attendance submitted successfully'], 200);
         return response()->json([
            'message' => 'scuccess',
        ], 200);
    }
    
       public function submitStudentAttendance(Request $request, $client)
{
    changeDB($client);

    // ✅ Validate request
    $request->validate([
        'roll_numbers' => 'present|array',
        'absent_roll_numbers' => 'present|array',
    ]);

    $presentRollNumbers = $request->input('roll_numbers');
    $absentRollNumbers  = $request->input('absent_roll_numbers');
    $today = now()->toDateString();

    // ✅ Handle Present Students
    foreach ($presentRollNumbers as $rollNumber) {
        $student = Student::where('roll_no', $rollNumber)->first();
        if (!$student) continue;

        $attendance = StudentAttendance::where('roll_no', $rollNumber)
            ->whereDate('created_at', $today)
            ->first();

        if ($attendance) {
            // 🔁 Update existing record
            $attendance->attendance_status = true;
            $attendance->updated_at = now();
            $attendance->save();
        } else {
            // 🆕 Create new record
            StudentAttendance::create([
                'roll_no' => $rollNumber,
                'name' => getFullName($student->first_name, $student->middle_name, $student->last_name),
                'class' => $student->schoolClass->class_name,
                'section' => $student->section,
                'session' => getCurrentSession(),
                'attendance_status' => true,
            ]);
        }
    }

    // ✅ Handle Absent Students
    foreach ($absentRollNumbers as $rollNumber) {
        $student = Student::where('roll_no', $rollNumber)->first();
        if (!$student) continue;

        $attendance = StudentAttendance::where('roll_no', $rollNumber)
            ->whereDate('created_at', $today)
            ->first();

        if ($attendance) {
            // 🔁 Update existing record
            $attendance->attendance_status = false;
            $attendance->updated_at = now();
            $attendance->save();
        } else {
            // 🆕 Create new record
            StudentAttendance::create([
                'roll_no' => $rollNumber,
                'name' => getFullName($student->first_name, $student->middle_name, $student->last_name),
                'class' => $student->schoolClass->class_name,
                'section' => $student->section,
                'session' => getCurrentSession(),
                'attendance_status' => false,
            ]);
        }
    }

    return response()->json(['message' => 'Attendance submitted successfully'], 200);
}
    
        public function uploadProfilePic(Request $request, $client)
    {
        try {
            changeDB($client);
            $validator = Validator::make($request->all(), [
                'pic'                        => 'required|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'staff_id'                           => 'required|string|max:255',
            ]);
            if ($validator->fails()) {
                //  dd($validator->errors());
                // Return a success response
                return response()->json(['message' => 'Image Upload is Failed'.$validator->errors()], 401);
            }

                $data = $validator->validated();

                        // Search for a student with the given roll_no
                $staff   = Staff::where('staff_id', $data['staff_id'])->first();
                $user    = User::where('staff_id', $data['staff_id'])->first();

                if ($staff) {
                     $school  = getSchool($client);
                    $previousPic = $staff->pic;

                    // Delete the previous picture file, if it exists
                    if ($previousPic && File::exists(public_path('storage/' . $previousPic))) {
                        File::delete(public_path('storage/' . $previousPic));
                    }

                    $staff_id = $data['staff_id'];
                    $picName = null;
                    if ($request->hasFile('pic')) {
                        $schoolLogo = $request->file('pic');
                        $picName = $school->slug . '/staffs/' . $staff_id . '.' . $schoolLogo->getClientOriginalExtension(); // Construct new logo filename
                        // Move the uploaded file to the appropriate directory
                        $path = $schoolLogo->move('storage/' . $school->slug . '/staffs', $picName);
                        // Save the logo path in the data array
                        $data['pic'] = 'storage/' . $picName;
                    }
                        $staff->update($data);
                        // Update the "pic" field
                        $user->pic = $picName;
                        // Save the changes to the database
                        $user->save();
                }

            // Redirect back to the previous screen

        // Return a success response
        return response()->json(['message' => 'Profile Pic Update successfully'], 200);
            // $redirectTo = route('add_new_student', ['client' => getCurrentClientName($request->path())]);
            // return redirect($redirectTo)->with('success', 'Student created successfully');
        } catch (\Exception $e) {
            // Handle any other exceptions
            return response()->json(['message' => 'Image Upload is Failed'.$e->getMessage()], 401);
        }
    }
  public function updateStaffProfile(Request $request,$client)
    {

        try {
            changeDB($client);
            $validator = Validator::make($request->all(), [
                'staff_id'                   => 'required|string|max:255',
                'first_name'                 => 'required|string|max:255',
                'last_name'                  => 'nullable|string|max:255',
                'middle_name'                => 'nullable|string|max:255',
                'father_name'                => 'nullable|string|max:255',
                'gender'                     => 'required|string|in:M,F,O',
                'category'                   => 'nullable|string|in:GEN,SC,ST,EWS,OTH',
                'joining_date'               => 'nullable|date',
                'dob'                        => 'nullable|date',
                'religion'                   => 'nullable|string|in:HINDU,MUSLIM,CHRISTIAN,SIKHS,BODH,JAIN,OTH',
                'blood_group'                => 'nullable|string',
                'adhar_no'                   => 'nullable|string|max:255',
                'address'                    => 'nullable|string|max:255',
                'district'                   => 'nullable|string|max:255',
                'state'                      => 'nullable|string|max:255',
                'email'                      => 'nullable|email|max:255',
                'contact_no'                 => 'nullable|string|regex:/^[0-9]{10}$/',
                'extra_qualification'        => 'nullable|string|max:255',
                'experience'                 => 'nullable|string|max:255',
                'bank_name'                  => 'nullable|string|max:255',
                'bank_branch_name'           => 'nullable|string|max:255',
                'bank_account_no'            => 'nullable|string|max:255',
                'bank_branch_ifsc_code'      => 'nullable|string|max:255',
                'nationality'                => 'nullable|string|max:255',
                'lastQualification'          => 'nullable|string|max:255',
                'expertInSubjects'           => 'nullable|array',
                'expertInSubjects.*'         => 'nullable|string', // Each roll number should be a string
                'pan_no'                     => 'nullable|string|max:255',
                'epfo_account_no'            => 'nullable|string|max:255',
                'biomatric_id'               => 'nullable|string|max:255',

            ]);
            if ($validator->fails()) {
                //dd($validator->errors());
                 // Return a success response
                 return response()->json(['message' => 'Validation Error'.$validator->errors()], 401);
            }

            $data = $validator->validated();

            // Search for a student with the given roll_no
            $staff        = Staff::where('staff_id', $data['staff_id'])->first();
            $user         = User::where('staff_id', $data['staff_id'])->first();
            $dataToUpdate = [
                'name'    => getFullName($data['first_name'],$data['middle_name'],$data['last_name']),
                'email' => $data['email'],
                // Add more columns as needed
            ];

            if ($staff) {
                    $expertSubjects            = implode(", ", $data['expertInSubjects']);
                    $data['expertInSubjects'] = $expertSubjects;
                    $user->update($dataToUpdate);
                    $staff->update($data);

            }

           // Return a success response
           return response()->json(['message' => 'Profile Update successfully','staff'=>$staff], 200);

        } catch (\Exception $e) {
            // Handle any other exceptions
            return response()->json(['message' => 'Validation Error'.$e->getMessage()], 401);
        }
    }
    
      public function changeStaffPassword(Request $request,$client)
    {

        try {
            changeDB($client);
            $validator = Validator::make($request->all(), [
                'staff_id'                   => 'required|string|max:255',
                'password'                   => 'required|string', // Each roll number should be a string

            ]);
            if ($validator->fails()) {
                //dd($validator->errors());
                 // Return a success response
                 return response()->json(['message' => 'Validation Error'.$validator->errors()], 401);
            }

            $data = $validator->validated();

            // Search for a student with the given roll_no
            $staff        = Staff::where('staff_id', $data['staff_id'])->first();
            $user         = User::where('staff_id', $data['staff_id'])->first();
            $password     = Hash::make($data['password']);
            $dataToUpdate = [
                'password' => $password,
                // Add more columns as needed
            ];

            if ($staff) {
                    $staff->update($dataToUpdate);
                    $user->update($dataToUpdate);
            }

           // Return a success response
           return response()->json(['message' => 'Change Password successfully'], 200);

        } catch (\Exception $e) {
            // Handle any other exceptions
            return response()->json(['error' => 'Validation Error'.$e->getMessage()], 401);
        }
    }
    
public function classWiseFeesInfo(Request $request,$client)
    {

        try {
    changeDB($client);
    $staff_id = $request->input('staff_id');
    $class = $request->input('class');
    $section = $request->input('section');
    $medium = $request->input('medium');
    $stream = $request->input('stream');
    $classStudentFeesDetail = [];
    $staff_id = $request->input('staff_id');
    
    // Check if the staff is the class teacher of a specific class and section
 $staff = Staff::where('staff_id', $staff_id)
              ->whereIn('post', ['ADMIN', 'ACCOUNTANT'])
              ->first();
        
    if(isStaffAlloted($staff_id, $class, $section, $medium, $stream) || $staff )
    {
    if ($request->input('class')) {
        //  dd($medium);
          $session = getCurrentSession();
        // $students = Student::where('class', $request->input('class'))->get();
    $students = Student::where('class', $request->input('class'))
    ->when($request->input('section') !== 'All', function ($query) use ($request) {
        $query->where('section', $request->input('section'));
    })
    ->when($request->input('stream') !== 'All', function ($query) use ($request) {
        $query->where('stream', $request->input('stream'));
    })
   
    ->when($request->input('medium') !== 'All', function ($query) use ($request) {
        $query->where('medium', $request->input('medium'));
    })
    // ->where('session', $session)
    ->orderBy('first_name', 'asc')
    ->get();
        $totalDues = 0;
        if ($students) {
            foreach ($students as $student) {
                // Assuming getFeesStructureForEachMonthOptimize returns an array or data structure
                $feesDetail = getStudentFeesByRollNo($student->roll_no,['ALL']);
                $totalDues += $feesDetail['due_fees'];
                $classStudentFeesDetail[] =  getStudentFeesByRollNo($student->roll_no,['ALL']);//$this->getFeesOfStudent($student);
            }
        }
    }

    // Return a success response
    return response()->json(['students' => $classStudentFeesDetail, 'total_dues' => $totalDues], 200);
    }
    // Staff does not exist or is not active
    return response()->json(['message' => 'Access denied: You are not authorized for this class. Please contact the administrator for assistance.'], 404);

        } catch (\Exception $e) {
            // Handle any other exceptions
            return response()->json(['error' => 'Validation Error'.$e->getMessage()], 401);
        }
    }

    public function getFeesOfStudent($student)
    {

            $selectedSession    = getSelectedSession();
            $studentStatus      = getStudentFlag($student->admission_date,getCurrentSession());
            $monthlyData        = (new StudentController)->getFeesStructureForEachMonthOptimize($student, $selectedSession);
            $feesDetail         = $monthlyData['data']; //$this->getFeesStructureForEachMonthOptimize($student,$selectedSession);
            $masterPanelData    = $monthlyData['master_panel'];

            $getTotalFeesSetupTillMonth = $masterPanelData['totalFeesSetupTillCurrMonth'];//getTotalFeesSetupsForTillMonth($student,$selectedSession );
            $getTotalFeesSetupForYear   = $masterPanelData['totalFeesForYear'];//getTotalFeesSetupsForYear($student,$selectedSession );
            $getTotalDiscountForSession = $masterPanelData['totalDiscountForYear'];//getTotalDiscountForSession($student,$selectedSession);
            $getTotalPaidFeesForSession = $masterPanelData['TotalPaidFeesForYear'];//intval(getTotalPaidFeesForSession($student,$selectedSession));
            $totalFees                  = '₹'.$getTotalFeesSetupTillMonth.'/₹'.$getTotalFeesSetupForYear;
            $totalPaid                  = '₹'.$getTotalPaidFeesForSession.'/₹'.$getTotalFeesSetupTillMonth;
            $totalBalance               = $getTotalFeesSetupTillMonth - $getTotalPaidFeesForSession;
            $totalDuesTillDate          = $getTotalFeesSetupTillMonth - $getTotalPaidFeesForSession;
            $student['currentSessionSubmitFees']              = $totalPaid;
            $student['currentSessionBalanceFees']             = '₹'.$totalBalance;
            $student['totalArrears']                          = '₹'.$totalDuesTillDate;
            $student['father_contact']                        = $student->father_contact ?? '';
            $student['feesStatus']                            = $totalBalance > 2000 ? 'DEFAULTER' : 'OK';
            $student['Monthly_summary']                       = $monthlyData['monthly_summary'];
            $feesInfo                                         = [
                                                                    'student'                          => $student,
                                                                    // 'totalFees'                        => $totalFees,
                                                                    // 'totalDiscount'                    => $getTotalDiscountForSession,
                                                                    // 'currentSessionSubmitFees'         => $totalPaid,
                                                                    // 'currentSessionBalanceFees'        => $totalBalance,
                                                                    // 'totalArrears'                     => $totalDuesTillDate
                                                                 ];

            return $feesInfo;
        }

    public function staffAttendanceStatus(Request $request,$client)
    {

        try {
        changeDB($client);
        $classStudentFeesDetail = [];
       
        if ($request->input('staff_id')) {
            $staff           = Staff::where('staff_id', $request->input('staff_id'))->first();
            $attendance      = $this->getAttendance($staff->staff_id);
            $attendanceArray = $attendance->values()->all();
    
        }
    
        // Return a success response
        return response()->json(['data'=>$attendanceArray], 200);
    
            } catch (\Exception $e) {
                // Handle any other exceptions
                return response()->json(['error' => 'Validation Error'.$e->getMessage()], 401);
            }
    }

public function getAttendance($staffID)
    {
    $session = getCurrentSession();
    $month   = intval(7);
    $currentSessionStartDate = getCurrentSessionStartDate();
    $currentSessionEndDate   = getCurrentSessionEndDate();
    $sundays = getSundaysOfCurrentSession($currentSessionStartDate, $currentSessionEndDate);
    $uniqueDates = SchoolAcademicCalendar::getUniqueHolidaysDatesForSession();
    $currentYear = getCurrentYear();
    $attendance = EmpAttendance::select(
        DB::raw('DATE(time) as date'),
        DB::raw('DATE_FORMAT(MIN(time), "%h:%i %p") as intime'),
        DB::raw('DATE_FORMAT(MAX(time), "%h:%i %p") as outtime'),
        DB::raw('TIMEDIFF(MAX(time), MIN(time)) as duration'),
        DB::raw('"Working Day" as status') // "W" for database dates
    )
    ->where('empid', $staffID)
    ->whereBetween(DB::raw('DATE(time)'), [$currentSessionStartDate, $currentSessionEndDate])
    ->whereNotIn(DB::raw('DATE(time)'), $uniqueDates->map->toDateString()->toArray())
    ->groupBy(DB::raw('DATE(time)'))
    ->get();

    // Convert Carbon dates to strings for comparison
    $uniqueDateStrings = $uniqueDates->map->toDateString()->toArray();

    $startDate = Carbon::parse($currentSessionStartDate);
    // Get the current date
    $currentDate = Carbon::today();
    // Loop from the start date to the current date
     $expectedDates = [];
    while ($startDate->lte($currentDate)) {
        // Add the current date to the list
        $expectedDates[] = $startDate->toDateString();

        // Move to the next day
        $startDate->addDay();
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
            'day_status' => 'Sunday'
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
            'day_status' => 'Holiday'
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

        return $uniqueDatesWithStatus;
          }
          
    public function getStudentFullDetail(Request $request, $client)
    {
        changeDB($client);
        $student = Student::where('roll_no',$request->input('roll_no'))->first();
        if($student)
        {
            $selectedSession    = getSelectedSession();
            $studentStatus      = getStudentFlag($student->admission_date, getCurrentSession());
            $monthlyData        = (new StudentController)->getFeesStructureForEachMonthOptimize($student, $selectedSession);
            $feesDetail         = $monthlyData['data']; //$this->getFeesStructureForEachMonthOptimize($student,$selectedSession);
            $masterPanelData    = $monthlyData['master_panel'];

            $getTotalFeesSetupTillMonth = $masterPanelData['totalFeesSetupTillCurrMonth']; //getTotalFeesSetupsForTillMonth($student,$selectedSession );
            $getTotalFeesSetupForYear   = $masterPanelData['totalFeesForYear']; //getTotalFeesSetupsForYear($student,$selectedSession );
            $getTotalDiscountForSession = $masterPanelData['totalDiscountForYear']; //getTotalDiscountForSession($student,$selectedSession);
            $getTotalPaidFeesForSession = $masterPanelData['TotalPaidFeesForYear']; //intval(getTotalPaidFeesForSession($student,$selectedSession));
            $totalFees                  = '₹' . $getTotalFeesSetupTillMonth . '/₹' . $getTotalFeesSetupForYear;
            $totalPaid                  = '₹' . $getTotalPaidFeesForSession . '/₹' . $getTotalFeesSetupTillMonth;
            $totalBalance               = $getTotalFeesSetupTillMonth - $getTotalPaidFeesForSession;
            $totalDuesTillDate          = $getTotalFeesSetupTillMonth - $getTotalPaidFeesForSession;

            $feesSummary                = [
                'totalFeesTillMonth'      =>  $getTotalFeesSetupTillMonth,
                'totalFeesForYear'        =>  $getTotalFeesSetupForYear,
                'totalDiscountForSession' =>  $getTotalDiscountForSession,
                'totalPaidFeesForSession '=>  $getTotalPaidFeesForSession,
                'totalFees'               =>  $totalFees,
                'totalPaid'               =>  $totalPaid,
                'totalBalance'            =>  $totalBalance,
                'totalDuesTillDate'       =>  $totalDuesTillDate
            ];

            $studentInfo                = [
                'student'              => $student,
                'feesSummary'          => $feesSummary,
                'Monthly_summary'   => $monthlyData['monthly_summary']
            ];
            return response()->json(['student_info' => $studentInfo], 200);
        }
        else
        {
            return response()->json(['error' => 'Sorry roll_no is not exist.'], 401);
        }
    }
    
    
public function getStudentFullInfo(Request $request, $client)
{
    // 1. Switch Database
    changeDB($client);

    // 2. Validate that roll_no was actually sent
    $rollNo = $request->input('roll_no');
    if (!$rollNo) {
        return response()->json(['error' => 'Roll number is required.'], 400);
    }

    // 3. Fetch student with Relationships (Eager Loading)
    // This ensures you get class names and other linked data in the JSON
    $student = Student::with(['schoolClass', 'prevSchoolClass']) 
        ->where('roll_no', $rollNo)
        ->first();

    if ($student) {
        return response()->json([
            'status' => 'success',
            'student_info' => [
                'student' => $student
            ]
        ], 200);
    } else {
        // Use 404 for missing records
        return response()->json(['error' => 'Sorry, roll number does not exist.'], 404);
    }
}
    
    public function storeApplyLeaveOfStaff(Request $request, $client)
    {

        changeDB($client);
        // Validate the request

        $data = $request->all();
        $staff = Staff::where('staff_id',$data['staff_id'])->first();
        if($staff)
        {
            $data['staff_full_name'] = getFullName($staff->first_name,$staff->middle_name,$staff->last_name);
        }
        // Create a new record
        $applyLeave = ApplyLeaveForStaff::create($data);

        // Return a response
        return response()->json([
            'message' => 'Leave application created successfully!',
            'data' => $applyLeave
        ], 201);
    }
    
    public function staffLeaveListByStaffId(Request $request, $client)
    {
        // Change database based on the client
        changeDB($client);
    
        // Get all request data
        $data = $request->all();
    
        // Check if 'All' is passed, then get all staff leaves in descending order by id
        if ($data['staff_id'] === 'All') {
            $staffLeaves = ApplyLeaveForStaff::orderBy('id', 'desc')->get();
        } else {
            // Retrieve leaves for specified staff_id, ordered by id in descending order
            $staffLeaves = ApplyLeaveForStaff::where('staff_id', $data['staff_id'])
                ->orderBy('id', 'desc')
                ->get();
        }
    
        // Check if leaves exist
        if ($staffLeaves->isEmpty()) {
            return response()->json(['message' => 'fail'], 404);
        }
        
     // Format the dates to dd-mm-yyyy
        $staffLeaves = $staffLeaves->map(function ($leave) {
            // Ensure the date fields are in Carbon instance
            $leave->from_date = Carbon::parse($leave->from_date)->format('d-m-Y');
            $leave->to_date = $leave->to_date ? Carbon::parse($leave->to_date)->format('d-m-Y') : 'N/A';
            $leave->created_at = Carbon::parse($leave->created_at)->format('d-m-Y');
            $leave->updated_at = Carbon::parse($leave->updated_at)->format('d-m-Y');
            $leave->create_date = Carbon::parse($leave->created_at)->format('d-m-Y');
            
            // Add any other date fields you need to format
            return $leave;
        });
    
        // Return success message with leaves list
        return response()->json([
            'message' => 'success',
            'leavesList' => $staffLeaves
        ], 200);
    }
    
       public function updateStaffLeave(Request $request, $client)
    {
        // Change database based on the client
        changeDB($client);

        // Get all request data
        $data        = $request->all();

        $staff       = Staff::where('staff_id',$data['staff_id'])->first();
        $leave       = ApplyLeaveForStaff::find($data['leave_id']);


        $staff = Staff::where('staff_id', $data['staff_id'])->first();
        $leave = ApplyLeaveForStaff::find($data['leave_id']);

        // Check if the staff exists, the leave exists, and the staff's post is either PRINCIPAL or ADMIN
        if ($leave && $staff && in_array($staff->post, ['PRINCIPAL', 'ADMIN','OFFICE_MANAGER'])) {


            if($staff->post === 'PRINCIPAL')
            {
                $leave->approved_by_principal_status = $data['approved_status'] ?? $leave->approved_by_principal_status;
                $leave->principal_note               = $data['note'] ?? $leave->principal_note;
                $leave->principal_approved_date      =  now()->toDateString();
            }
            else
            {
                $leave->approved_by_admin            = $data['approved_status'] ?? $leave->approved_by_principal_status;
                $leave->admin_note                   = $data['note'] ?? $leave->principal_note;
                $leave->admin_approved_date          =  now()->toDateString();
            }
            // Save the updated leave record
            $leave->save();

            // Optionally, return a response
            return response()->json([
                'message' => 'Leave updated successfully',
                'leave' => $leave
            ], 200);
        } else {
            return response()->json([
                'message' => 'Leave or Staff not found or Staff is not authorized to update the leave'
            ], 403); // 403 Forbidden: Staff is not authorized
        }
    }
    
    public function deleteApplyLeaveOfStaff(Request $request, $client)
    {

        // Change database based on the client
        changeDB($client);
        $data  = $request->all();
        // Find the leave record by its ID
        $leave = ApplyLeaveForStaff::find($data['leave_id']);

        // Check if the leave record exists
        if (!$leave) {
            return response()->json(['message' => 'Leave record not found'], 404);
        }

        try {
            // Delete the leave record
            $leave->delete();

            // Return a success message
            return response()->json(['message' => 'Leave record deleted successfully'], 200);
        } catch (\Exception $e) {
            // Return an error message
            return response()->json(['message' => 'Error deleting leave record'], 500);
        }
    }
    
    public function takeStaffAttendance(Request $request, $client)
    {

        try {
        changeDB($client);
        // Validate the request
        $data                = $request->all();
        $data['time']        = Carbon::now('Asia/Kolkata');
        $data['verify_mode'] = 'APP';
        $data['inout']       = 0;
        $data['event']       = 0;
        $data['note']        = '';

        EmpAttendance::create($data);

        // Return a response
        return response()->json([
            'message' => 'Staff attendance recorded successfully!',
        ], 201);
    } catch (\Exception $e) {
        // Return an error message
        return response()->json(['message' => 'Error:'.$e->getMessage()], 500);
    }

    }
public function getClassSubjectAllStaffList(Request $request, $client)
{
    // Switch the database for the client
    changeDB($client);

    // Get all active classes and subjects
    $classes = SchoolClass::where('active_status', 'YES')->get();
    $subjects = Subject::all();

    // Get today's date
    $today = Carbon::today();

    // Get all staff with their min and max attendance times for today
    $staffs = Staff::with(['attendances' => function ($query) use ($today) {
        $query->whereDate('time', $today)
              ->select('empid',
                       DB::raw('MIN(time) as min_time'),
                       DB::raw('MAX(time) as max_time'))
              ->groupBy('empid');
    }])->get();

    // Format the response to include all staff fields and attendance details
    $staffList = $staffs->map(function($staff) {
        $attendance = $staff->attendances->first();
        $minTime = $attendance ? Carbon::parse($attendance->min_time)->format('d/m/Y h:i A') : 'N/A';  // Format the min_time
        $maxTime = $attendance ? Carbon::parse($attendance->max_time)->format('d/m/Y h:i A') : 'N/A';  // Format the max_time

        // Return the complete staff data along with min/max time
        return array_merge($staff->toArray(), [
            'min_time' => $minTime,
            'max_time' => $maxTime,
        ]);
    });

    // Return classes, subjects, and staff attendance info as a JSON response
    return response()->json([
        'classes' => $classes,
        'subjects' => $subjects,
        'staffs' => $staffList
    ]);
}

   
    public function getExamList(Request $request, $client)
    {
        try {
            changeDB($client);

            $session = $request->input('session', getCurrentSession());
            $class = $request->input('class'); // Get the class from request

            // Fetch exams applicable for the given class
            $exams = Exam::where('session', $session)
                         ->when($class, function ($query, $class) {
                             // Use FIND_IN_SET to check if class is in the comma-separated list
                             return $query->whereRaw("FIND_IN_SET(?, for_classes)", [$class]);
                         })
                         ->get();

            // Return a response with the exams
            return response()->json([
                'message' => 'Exams retrieved successfully!',
                'exams'   => $exams
            ], 200);

        } catch (\Exception $e) {
            // Return an error message
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
    
    public function getExamSubjectList(Request $request, $client)
    {
        try {
            changeDB($client);

            $examID = $request->input('exam_slug'); // Get the class from request

            // Fetch exams applicable for the given class
            $exam_subjects = ExamSubjectSetting::where('exam_slug',$examID)->get();

            // Return a response with the exams
            return response()->json([
                'message' => 'Exams retrieved successfully!',
                'exam_subjects'   => $exam_subjects
            ], 200);

        } catch (\Exception $e) {
            // Return an error message
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

 public function storeExamMarks(Request $request, $client)
    {

        try {
            changeDB($client);
            // Validate the incoming request
            $validatedData = $request->validate([
                'class'                     => 'required|string',
                'exam_slug'                 => 'required|string',
                'subject_slug'              => 'required|string',
                'theory_max_marks'          => 'required|string',
                'practical_max_marks'       => 'nullable|string',
                'updated_by'                => 'required|string',
                'marks'                     => 'required|array',
                'marks.*.roll_no'           => 'required|string',
                'marks.*.theory_marks'      => 'required|integer',
                'marks.*.practical_marks'   => 'required|integer',
                'marks.*.grades'            => 'nullable|string',
                'marks.*.remarks'           => 'nullable|string',
                'marks.*.is_absent'         => 'nullable|integer', // <--- Naya field validation mein
            ]);

            // Extract the common data from the request
            $class              = $request->input('class');
            $examId             = $request->input('exam_id');
            $examSlug           = $request->input('exam_slug');
            $subjectSlug        = $request->input('subject_slug');
            $theoryMaxMarks     = $request->input('theory_max_marks');
            $practicalMaxMarks  = $request->input('practical_max_marks');
            $createdBy          = $request->input('updated_by');
            $updatedBy          = $request->input('updated_by');
            $session            = getCurrentSession();

            // Fetch exam and subject details
            $exam    = Exam::where("exam_slug", $examSlug)
                ->where("session", $session)
                ->first();
            $subject = Subject::where("slug", $subjectSlug)->first();

            if ($exam && $subject) {
                // Loop through the marks array and insert or update each record
                foreach ($request->marks as $mark) {
                    $student = Student::where('roll_no', $mark['roll_no'])->first();
                    if ($student) {
                        // Check if the student has a marksheet for the session, if not, create one
                        $studentObj = StudentMarksheet::where('roll_no', $mark['roll_no'])
                            ->where('session', $session)
                            ->first();

                        if (!$studentObj) {
                            StudentMarksheet::create([
                                'roll_no'     => $student->roll_no,
                                'name'        => getFullName($student->first_name, $student->middle_name, $student->last_name),
                                'father_name' => $student->father_name,
                                'class'       => $student->class,
                                'section'     => $student->section,
                                'mother_name' => $student->mother_name,
                                'dob'         => $student->dob,
                                'address'     => $student->address,
                                'pic'         => $student->pic,
                                'session'     => $session,
                            ]);
                        }

                        // Update or create exam marks for the student
                        ExamMark::updateOrCreate(
                            [
                                'roll_no' => $student->roll_no,
                                'exam_id' => $exam->id,
                                'subject_slug' => $subject->slug,
                                'session' => $session,
                            ],
                            [
                                'class'     => $student->class,
                                'section'   => $student->section,
                                'exam_slug' => $exam->exam_slug,
                                'subject_name' => $subject->subject_name,
                                'theory_max_marks' => $theoryMaxMarks,
                                'theory_obtain_marks' => $mark['theory_marks'],
                                'grade' => $mark['grades'],
                                'remarks' => $mark['remarks'],
                                'practical_max_marks' => $practicalMaxMarks,
                                'practical_obtain_marks' => $mark['practical_marks'],
                                'is_absent'              => $mark['is_absent'] ?? 0, // <--- Database mein save
                                'created_by' => $createdBy, // Only if it's for a new record
                                'updated_by' => $createdBy, // Updates this field every time
                            ]
                        );
                    }
                }
            } else {
                return response()->json(['error' => 'Exam or Subject not found'], 404);
            }

            // Return a success response if no errors occurred
            return response()->json(['message' => 'Marks added/updated successfully'], 200);

        } catch (\Exception $e) {
            // Return an error response with the exception message
            return response()->json([
                'error' => 'An error occurred while processing the request.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getSubjectExamMarks(Request $request, $client)
    {
        try {
            changeDB($client);

            $session        = $request->input('exam_slug', getCurrentSession());
            $class          = $request->input('class'); // Get the class from request
            $section        = $request->input('section'); // Get the class from request
            $examSlug       = $request->input('exam_slug'); // Get the class from request
            $subjectSlug    = $request->input('subject_slug'); // Get the class from request

            // Fetch exams applicable for the given class
            $examMarks      = ExamMark::where('session',getCurrentSession())
                                        ->where('class',$class)
                                        ->where('section',$section)
                                        ->where('exam_slug',$examSlug)
                                        ->where('subject_slug',$subjectSlug)
                                        ->get();

            // Return a response with the exams
            return response()->json([
                'message' => 'Exams retrieved successfully!',
                'marks'   => $examMarks
            ], 200);
        } catch (\Exception $e) {
            // Return an error message
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
    
    //   public function studentListWithMarks($client, Request $request)
    // {
    //     changeDB($client);
    //     $class = $request->input('class');
    //     $section = $request->input('section', 'A');
    //     $examId = $request->input('exam');
    //     $subjectSlug = $request->input('subject');

    //     // Check if exam_slug and subject_slug are present in exam_marks for the current session
    //     $examMarksExists = ExamMark::where('exam_slug', $examId)
    //         ->where('subject_slug', $subjectSlug)
    //         ->where('session', getCurrentSession())
    //         ->where('class', $class)
    //         ->where('section', $section)
    //         ->exists();

    //     // Fetch students based on class and section
    //     $studentsQuery = Student::where('students.class', $class) // Specify the table name
    //         ->where('students.section', $section); // Specify the table name

    //     // If exam marks exist, join with exam_marks
    //     if ($examMarksExists) {
    //         $studentsQuery->leftJoin('exam_marks', 'students.roll_no', '=', 'exam_marks.roll_no')
    //             ->select('students.*',
    //                      'exam_marks.theory_obtain_marks',
    //                      'exam_marks.practical_obtain_marks',
    //                      'exam_marks.grade',
    //                      'exam_marks.remarks')
    //             ->where('exam_marks.exam_slug', $examId)
    //             ->where('exam_marks.subject_slug', $subjectSlug);
    //     }

    //     $students = $studentsQuery->get();

    //     // Check if students exist
    //     if ($students->isEmpty()) {
    //         return response()->json(['message' => 'fail'], 404);
    //     }

    //     // Add additional attributes to each student
    //     $students = $students->map(function ($student) {
    //         // Add a new attribute, e.g., 'full_name'
    //         $student->full_name = getFullName($student->first_name, $student->middle_name, $student->last_name);

    //         // Additional attributes if necessary
    //         return $student;
    //     });

    //     return response()->json([
    //         'message' => 'success',
    //         'students' => $students
    //     ], 200);
    // }
    
    public function studentListWithMarks($client, Request $request)
{
    changeDB($client);

    $class = $request->input('class');
    $section = $request->input('section', 'A');
    $examId = $request->input('exam');
    $subjectSlug = $request->input('subject');

    // Fetch students along with marks (if exists)
    $students = Student::leftJoin('exam_marks', function ($join) use ($examId, $subjectSlug) {
            $join->on('students.roll_no', '=', 'exam_marks.roll_no')
                ->where('exam_marks.exam_slug', '=', $examId)
                ->where('exam_marks.subject_slug', '=', $subjectSlug);
        })
        ->where('students.class', $class)
        ->where('students.section', $section)
        ->select(
            'students.*',
            \DB::raw('COALESCE(exam_marks.theory_obtain_marks, 0) as theory_obtain_marks'),
            \DB::raw('COALESCE(exam_marks.practical_obtain_marks, 0) as practical_obtain_marks'),
            \DB::raw('COALESCE(exam_marks.grade, NULL) as grade'),
            \DB::raw('COALESCE(exam_marks.remarks, NULL) as remarks')
        )
        ->get();

    // Check if students exist
    if ($students->isEmpty()) {
        return response()->json(['message' => 'fail'], 404);
    }

    // Add additional attributes to each student
    $students = $students->map(function ($student) {
        $student->full_name = getFullName($student->first_name, $student->middle_name, $student->last_name);
        return $student;
    });

    return response()->json([
        'message' => 'success',
        'students' => $students
    ], 200);
}

    
    
    public function uploadStudetProfilePic(Request $request, $client)
    {
        try {
            changeDB($client);

            // Validate the incoming request
            $validator = Validator::make($request->all(), [
                'pic'     => 'required|mimes:jpeg,png,jpg,gif,svg|max:20048', // Max file size 2MB
                'roll_no' => 'required|string|max:255',
            ]);

            // If validation fails, return the errors
            if ($validator->fails()) {
                return response()->json(['message' => 'Image Upload Failed: ' . $validator->errors()], 401);
            }

            // Retrieve validated data
            $data = $validator->validated();

            // Search for a student with the given roll_no
            $student = Student::where('roll_no', $data['roll_no'])->first();

            if ($student) {
                $school  = getSchool($client);
                $previousPic = $student->pic;

                // Delete the previous picture file if it exists
                if ($previousPic && File::exists(public_path('storage/' . $previousPic))) {
                    File::delete(public_path('storage/' . $previousPic));
                }

                // Process the uploaded image
                if ($request->hasFile('pic')) {
                    $schoolLogo = $request->file('pic');
                    $processedImageData = resizeAndCompressImage($schoolLogo); // Call the helper function

                    // Generate a unique file name based on roll_no
                    $picName = $school->slug . '/students/' . $data['roll_no'] . '.' . $schoolLogo->getClientOriginalExtension();
                   // $outputPath = public_path('storage/' . $picName);

                    // Save the processed image data to the output path
                    file_put_contents('storage/' . $picName, $processedImageData);

                    // Set the pic path in the database
                    $data['pic'] = 'storage/' . $picName;
                }

                // Update the student's record with the new pic path
                $student->update($data);
            }

            return response()->json(['message' => 'Profile Pic updated successfully'], 200);

        } catch (\Exception $e) {
            // Handle any other exceptions
            return response()->json(['message' => 'Image Upload Failed: ' . $e->getMessage()], 401);
        }
    }
    
    public function getSubjectListFromStaffID(Request $request, $client)
    {
        try {
            changeDB($client); // Change the DB connection

            $staffID = $request->input('staff_id'); // Get the staff ID from the request

            // Fetch distinct timetable records based on class, section, and subject
            $distinctIds = Timetable::where('staff_id', $staffID)
                ->selectRaw('MIN(id) as id') // Fetch minimum id for distinct rows
                ->groupBy('class', 'section', 'subject')
                ->pluck('id'); // Get the distinct timetable IDs

            // Fetch the distinct timetable records
            $subjects = Timetable::whereIn('id', $distinctIds)
                ->with(['subjectDetail', 'schoolClass']) // Eager load the relationships
                ->get();

            // Add custom attributes and exclude unwanted attributes using map()
            $subjects = $subjects->map(function ($subject) use($staffID) {

                // Get the related subject and school class
                $subjectObj  = $subject->subjectDetail;
                $classObj    = $subject->schoolClass;
                
                                // Query the TeachersSubjectCourseStatus model
                $lastRecord = TeachersSubjectCourseStatus::where('class', $subject->class)
                    ->where('section', $subject->section)
                    ->where('subject', $subject->subject)
                    ->where('staff_id', $staffID)
                    ->orderBy('created_at', 'desc') // Assuming you want the latest record by `created_at`
                    ->first(); // Fetch the first (latest) record
                    

               $maxUnitOrChapterNo = 0;

                    if($lastRecord)
                    {
                        $maxUnitOrChapterNo = TeachersSubjectCourseStatus::where('class', $subject->class)
                        ->where('section', $subject->section)
                        ->where('subject', $subject->subject)
                        ->where('staff_id', $staffID)
                        ->max('unit_or_chapter_no'); // Get the maximum unit_or_chapter_no
                    }
                  

                // Add custom attributes to the subject object
                $subject->subject_name = $subjectObj ? $subjectObj->subject_name : null;
                $subject->class_name = $classObj ? $classObj->class_name : null;
                $subject->last_chapter_no =  $lastRecord ?  $lastRecord->no_of_chapter_or_unit : 0  ;
                $subject->course_comp_per = $lastRecord ? round($maxUnitOrChapterNo / $lastRecord->no_of_chapter_or_unit,2) : 0;
              
                // Dynamically hide the subject_detail and school_class relationships
                $subject->makeHidden(['subjectDetail', 'schoolClass']);

                return $subject;
            });

            // Return a successful response with the subjects data
            return response()->json([
                'message'  => 'Classes and Subjects retrieved successfully!',
                'subjects' => $subjects,
            ], 200);
        } catch (\Exception $e) {
            // Return an error response if something goes wrong
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
    
 
    
    public function studentListForAttendance($client, Request $request)
{
    changeDB($client);
    $staff_id = $request->input('staff_id');
    $class = $request->input('class');
    $section = $request->input('section');
    
    // Check if the staff is the class teacher of a specific class and section
    $staff = Staff::where('staff_id', $staff_id)
                ->where('active_status', 'ACTIVE')
                ->whereJsonContains('class_teacher_of', $class)
                ->where(function($query) use ($section) {
                    $query->where('section', $section)
                          ->orWhere('section', 'ALL');
                })
                ->first();

    if ($staff) {
        // Fetch students based on class and section
        $students = Student::where('class', $class)
            ->where('section', $section)
            ->where('session',getCurrentSession())
            ->get();

        // Check if students exist
        if ($students->isEmpty()) {
            return response()->json(['message' => 'No students found'], 404);
        }

        // Add additional attributes to each student
        $students = $students->map(function ($student) {
            $student->full_name = getFullName($student->first_name, $student->middle_name, $student->last_name);
            $student->class = $student->schoolClass->class_name;
            return $student;
        });

        // Sort the students by class_roll_no (integer) and then by full_name (string)
        $students = $students->sort(function ($a, $b) {
            // Sort by class_roll_no (integer)
            $rollCompare = intval($a->class_roll_no) <=> intval($b->class_roll_no);
            if ($rollCompare !== 0) {
                return $rollCompare;
            }
            // Sort by full_name (string)
            return strcmp($a->full_name, $b->full_name);
        });

        return response()->json([
            'message' => 'success',
            'students' => $students->values() // Ensure consistent indexing
        ], 200);
    }

    // Staff does not exist or is not active
    return response()->json(['message' => 'Access denied: You are not authorized to take attendance for this class. Please contact the administrator for assistance.'], 404);
}

    
      public function uploadSubjectCourseStatus(Request $request, $client)
    {
        try {
            // Change the database connection based on the client
            changeDB($client);

            // Validate incoming request data
            $data = $request->validate([
                'staffID'        => 'required|string',
                'classSlug'      => 'required|string',
                'subject'    => 'required|string',
                'section'        => 'required|string',
                'chapterNo'      => 'required|string',
                'chapterName'    => 'nullable|string',
                'totalChapter'   => 'required|string',
                'description'    => 'nullable|string', // Corrected from 'array' to 'string' if it should be a text field
            ]);

            $staff = Staff::where('staff_id', $data['staffID'])->first();
            // Create a new record in the database
            TeachersSubjectCourseStatus::create([
                'staff_id'                => $data['staffID'],
                'staff_name'              => $staff ? $staff->full_name : '',
                'class'                   => $data['classSlug'],
                'section'                 => $data['section'],
                'subject'                 => $data['subject'],
                'unit_or_chapter_no'      => $data['chapterNo'],
                'chapter_name'            => $data['chapterName'],
                'no_of_chapter_or_unit'   => $data['totalChapter'],
                'description'             => $data['description'],
                'created_by'              => $data['staffID'] ?? 'system', // Assuming the creator is logged in or set to 'system'
            ]);

            // Return a success response
            return response()->json([
                'message' => 'Subject course status uploaded successfully!',
            ], 201); // 201 indicates resource creation success

        } catch (ValidationException $e) {
            // Handle validation errors specifically
            return response()->json(['message' => 'Validation Error', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            // Catch any other exceptions and return a standardized error response
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
    
        public function classWiseSubjectList(Request $request, $client)
         {
            try {
                changeDB($client); // Change the DB connection

                $classSlug = $request->input('class'); // Get the staff ID from the request
                $section   = $request->input('section'); // Get the staff ID from the request


                // Fetch distinct timetable records based on class, section, and subject
                $distinctIds = Timetable::where('class', $classSlug)
                    ->Where('section',$section)
                    ->selectRaw('MIN(id) as id') // Fetch minimum id for distinct rows
                    ->groupBy('class', 'section', 'subject')
                    ->pluck('id'); // Get the distinct timetable IDs

                // Fetch the distinct timetable records
                $subjects = Timetable::whereIn('id', $distinctIds)
                    ->with(['subjectDetail', 'schoolClass','teacherDetail']) // Eager load the relationships
                    ->get();

                // Add custom attributes and exclude unwanted attributes using map()
                $subjects = $subjects->map(function ($subject)  {

                    // Get the related subject and school class
                    $subjectObj  = $subject->subjectDetail;
                    $classObj    = $subject->schoolClass;
                    $teacher     = $subject->teacherDetail;

                    // Query the TeachersSubjectCourseStatus model
                    $lastRecord = TeachersSubjectCourseStatus::where('class', $subject->class)
                        ->where('section', $subject->section)
                        ->where('subject', $subject->subject)
                        ->where('staff_id', $subject->staff_id)
                        ->orderBy('created_at', 'desc') // Assuming you want the latest record by `created_at`
                        ->first(); // Fetch the first (latest) record

                        $maxUnitOrChapterNo = 0;
                        $subjectCompleteChapter = null;

                        if($lastRecord)
                        {
                            $maxUnitOrChapterNo = TeachersSubjectCourseStatus::where('class', $subject->class)
                            ->where('section', $subject->section)
                            ->where('subject', $subject->subject)
                            ->where('staff_id', $subject->staff_id)
                            ->max('unit_or_chapter_no'); // Get the maximum unit_or_chapter_no

                            $subjectCompleteChapter = TeachersSubjectCourseStatus::where('class', $subject->class)
                            ->where('section', $subject->section)
                            ->where('subject', $subject->subject)
                            ->where('staff_id', $subject->staff_id)
                            ->get();

                        }


                    // Add custom attributes to the subject object
                    $subject->subject_name      = $subjectObj ? $subjectObj->subject_name : null;
                    $subject->class_name        = $classObj ? $classObj->class_name : null;
                    $subject->last_chapter_no   =  $lastRecord ?  $lastRecord->no_of_chapter_or_unit : 0  ;
                    $subject->course_comp_per   = $lastRecord ? round($maxUnitOrChapterNo / $lastRecord->no_of_chapter_or_unit,2)*100 : 0;
                    $subject->last_chapter      = $lastRecord ? $maxUnitOrChapterNo : 0;
                    $subject->chapters_detail   = $lastRecord ? $subjectCompleteChapter : null;
                    $subject->teacher_name      = $teacher ? getFullName($teacher->first_name,$teacher->middle_name,$teacher->last_name) : null;
                    $subject->teacher_contact   = $teacher ? $teacher->contact_no : null;
                    $subject->teacher_pic       = $teacher ? $teacher->pic : null;

                    // Dynamically hide the subject_detail and school_class relationships
                    $subject->makeHidden(['subjectDetail', 'schoolClass','teacherDetail']);
                    return $subject;
                });

                // Return a successful response with the subjects data
                return response()->json([
                    'message'  => 'Classes and Subjects retrieved successfully!',
                    'subjects' => $subjects,
                ], 200);
            } catch (\Exception $e) {
                // Return an error response if something goes wrong
                return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
            }
         }
         
    //         public function studentListWithCompleteInfo($client, Request $request)
    // {
    //     changeDB($client);
    //     $class   = $request->input('class');
    //     $section = $request->input('section', 'A');

    //     // Fetch students based on class and section
    //     $students = Student::where('class', $class)
    //         ->where('section', $section)
    //         ->get();

    //     // Check if students exist
    //     if ($students->isEmpty()) {
    //         return response()->json(['message' => 'fail'], 404);
    //     }

    //     // Add additional attribute to each student
    //     $students = $students->map(function ($student) {
    //         // Add a new attribute, e.g., 'full_name'

    //         $student->full_name = getFullName($student->first_name, $student->middle_name, $student->last_name);
    //         $student->feesInfo  = (new ReportController)->getSingleStudentFeesInfo($student);
    //         $student->class     = $student->schoolClass->class_name;
    //         // You can add more attributes here as needed
    //         // $student->additional_attribute = 'some_value';
    //         return $student;
    //     });

    //     return response()->json([
    //         'message' => 'success',
    //         'students' => $students
    //     ], 200);
    // }
    
    public function studentListWithCompleteInfo($client, Request $request)
{
    changeDB($client);

    $class = $request->input('class');
    $section = $request->input('section'); // Do not default to 'A', leave it null
    
    // Fetch students based on class and optionally section
    $query = Student::where('class', $class);

    // Apply the section filter only if it's provided
    if ($section) {
        $query->where('section', $section);
    }

    $students = $query->get();

    // Check if students exist
    if ($students->isEmpty()) {
        return response()->json(['message' => 'fail'], 404);
    }

    // Add additional attributes to each student
    $students = $students->map(function ($student) {
        $student->full_name = getFullName($student->first_name, $student->middle_name, $student->last_name);
        $student->feesInfo  = (new ReportController)->getSingleStudentFeesInfo($student);
        $student->class     = $student->schoolClass->class_name;
        return $student;
    });

    return response()->json([
        'message' => 'success',
        'students' => $students
    ], 200);
}

    
    
       public function getExamShedule(Request $request, $client)
    {
        changeDB($client);
        // Fetch data and group by date, start_time, and end_time
        $examId = $request->input('exam_id'); // Get the class from request
        $exam   = Exam::where('id',$examId)->first();
        // Fetch exams applicable for the given class
        $data = ExamSubjectSetting::Where('exam_id','=',$examId)->get()
            ->groupBy(function ($item) {
                return $item->exam_date . '|' . $item->start_time . '|' . $item->end_time;
            })
            ->map(function ($group) {
                $subjects = $group->pluck('subject_id')->filter()->implode('/ ');

                return [
                    'date' => $group->first()->exam_date,
                    'start_time' => $group->first()->start_time,
                    'end_time' => $group->first()->end_time,
                    'subjects' => $subjects,
                    'exam_day' => $group->first()->exam_day,
                    'shift'    => $group->first()->shift
                ];
            });
            
          $shift1 = Carbon::parse($exam->shift1_start_time)->format('h:i A')
        . ' To ' .
        Carbon::parse($exam->shift1_end_time)->format('h:i A');

        $shift2 = Carbon::parse($exam->shift2_start_time)->format('h:i A')
                . ' To ' .
                Carbon::parse($exam->shift2_end_time)->format('h:i A');

        // Return response as JSON
        return response()->json( ["success"=>true,"data"=>array_values($data->toArray()),"shift1" =>  $shift1, "shift2" =>$shift2  ]);
    }
    
public function getDetailExamShedule(Request $request, $client)
{
    changeDB($client);
    $examId = $request->input('exam_id');

    // 1. Get Exam with all configuration details
    $exam = Exam::find($examId);
    if (!$exam) {
        return response()->json(['success' => false, 'message' => 'Exam not found'], 404);
    }

    // 2. Get the specific subject settings
    $schedule = ExamSubjectSetting::with('subject')
        ->where('exam_id', $examId)
        ->get()
        ->map(function ($item) {
            return [
                'subject_slug' => $item->subject_id,
                'is_grading'   => $item->is_grading,
                'theory_marks' => $item->theory_max_marks,
                'date'         => $item->exam_date,
                'shift'        => $item->shift,
                'exam_day'     => $item->exam_day,
            ];
        });

    return response()->json([
        "success"  => true,
        "exam"     => $exam,     // Full exam model
        "schedule" => $schedule  // Subject list
    ]);
}
    
    
    
      public function getLocation(Request $request, $client)
    {
        // Dynamically change the database connection
        changeDB($client);

        // Validate the incoming request
        $validatedData = $request->validate([
            'lati' => 'required|numeric|between:-90,90',
            'longi' => 'required|numeric|between:-180,180',
             'empid' => 'required|numeric',
        ]);

        // Extract latitude and longitude from request
        $latitude = $validatedData['lati'];
        $longitude = $validatedData['longi'];
        $empCode   = $validatedData['empid'];
        // Store the data in the database
        LocationTracker::create([
            'latitude' => $latitude,
            'longitude' => $longitude,
            'emp_code'  => $empCode
        ]);

        // Return a response
        return response()->json([
            'message' => 'Location stored successfully!',
            'data' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
        ], 201);
    }
    
 public function getEmployeeTrackLocations(Request $request, $client)
{
    // Dynamically change the database connection
    changeDB($client);
    
    // Validate the incoming request
    $validatedData = $request->validate([
        'empid' => 'required|numeric',
    ]);

    $empCode = $validatedData['empid'];

    // Fetch today's records only
    $locations = LocationTracker::where('emp_code', $empCode)
                ->whereDate('created_at', Carbon::today())
                ->get();

    // Return a response
    return response()->json([
        'message' => 'Location retrieved successfully!',
        'data' => $locations
    ], 200);
}
    
    
      /**
     * Store a new homework assignment
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeHomework(Request $request, $client)
    {
        changeDB($client);
        try {
            $validator = Validator::make($request->all(), [
                'class_slug' => 'required|string',
                'section' => 'required|string',
                'subject' => 'required|string',
                'title' => 'required|string',
                'discription' => 'required|string',
                'last_date' => 'required|date',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], Response::HTTP_BAD_REQUEST);
            }

            $user = User::where('staff_id',$request->created_by)->first();
            $homework = Homework::create([
                'class_slug' => $request->class_slug,
                'section' => $request->section,
                'subject' => $request->subject,
                'title' => $request->title,
                'discription' => $request->discription,
                'last_date' => $request->last_date,
                'created_by' =>  $user->id,
            ]);

            return response()->json([
                'message' => 'success',
                'data' => $homework
            ], Response::HTTP_CREATED);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'fail',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Get homework assignments based on filters
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getHomework(Request $request, $client)
    {
        changeDB($client);
        try {
            $query = Homework::with('creator');

            // Apply filters if provided
            if ($request->has('class_slug')) {
                $query->where('class_slug', $request->class_slug);
            }
            if ($request->has('section')) {
                $query->where('section', $request->section);
            }
            if ($request->has('subject')) {
                $query->where('subject', $request->subject);
            }

            // Get homework assignments
            $homework = $query->orderBy('created_at', 'desc')->get();

            return response()->json([
                'message' => 'success',
                'data' => $homework
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'fail',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    
    public function getClassAndSubjectList(Request $request, $client)
    {
        changeDB($client);
        try {
            
            $classes = SchoolClass::all();
            $subjects = Subject::orderBy('subject_name', 'asc')->get();
            return response()->json([
                'message' => 'success',
                'classes' => $classes,
                'subjects' => $subjects
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'fail',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    
     public function getHomeworkByRollNo(Request $request, $client)
    {

        changeDB($client);
        if ($request->has('roll_no')) {
            $student = Student::where('roll_no', $request->roll_no)->first();
            if($student)
            {
                $class_slug = $student->class;
                $section = $student->section;
                $homeworks = Homework::where('class_slug', $class_slug)
                    ->where('section', $section)
                    ->orderBy('created_at', 'desc')
                    ->get();

                // Group homework by date
                $groupedHomeworks = $homeworks->groupBy(function($item) {
                    return $item->created_at->format('d-m-Y');
                });

                // Return the homework data as a JSON response
                return response()->json([
                    'message' => 'success',
                    'data' => $groupedHomeworks
                ], Response::HTTP_OK);
            }
            return response()->json(['message' => 'Student not found'], 404);
        }
        return response()->json(['message' => 'roll_no is required'], 400);
    }
    
    
    
    public function getStudentFeesDetailByRollNo(Request $request, $client)
    {
        changeDB($client);
        $student = Student::where('roll_no', $request->input('roll_no'))
                            ->where('session', $request->input('session'))
                            ->first();
        if ($student) {
            $selectedSession            = $request->input('session');
            $monthlyData                = (new StudentController)->getFeesStructureForEachMonthOptimize($student, $selectedSession);
            $masterPanelData            = $monthlyData['master_panel'];
            $getTotalFeesSetupTillMonth = $masterPanelData['totalFeesSetupTillCurrMonth']; //getTotalFeesSetupsForTillMonth($student,$selectedSession );
            $getTotalFeesSetupForYear   = $masterPanelData['totalFeesForYear']; //getTotalFeesSetupsForYear($student,$selectedSession );
            $getTotalDiscountForSession = $masterPanelData['totalDiscountForYear']; //getTotalDiscountForSession($student,$selectedSession);
            $getTotalPaidFeesForSession = $masterPanelData['TotalPaidFeesForYear']; //intval(getTotalPaidFeesForSession($student,$selectedSession));
            $totalFees                  = '₹' . $getTotalFeesSetupTillMonth . '/₹' . $getTotalFeesSetupForYear;
            $totalPaid                  = '₹' . $getTotalPaidFeesForSession . '/₹' . $getTotalFeesSetupTillMonth;
            $totalBalance               = $getTotalFeesSetupTillMonth - $getTotalPaidFeesForSession;
            $totalDuesTillDate          = $getTotalFeesSetupTillMonth - $getTotalPaidFeesForSession;

            $feesSummary                = [
                'totalFeesTillMonth'      =>  $getTotalFeesSetupTillMonth,
                'totalFeesForYear'        =>  $getTotalFeesSetupForYear,
                'totalDiscountForSession' =>  $getTotalDiscountForSession,
                'totalPaidFeesForSession ' =>  $getTotalPaidFeesForSession,
                'totalFees'               =>  $totalFees,
                'totalPaid'               =>  $totalPaid,
                'totalBalance'            =>  $totalBalance,
                'totalDuesTillDate'       =>  $totalDuesTillDate
            ];

            $studentInfo                = [
                'feesSummary'          => $feesSummary,
                'Monthly_summary'      => $monthlyData['monthly_summary']
            ];
            return response()->json(['student_info' => $studentInfo], 200);
        } else {
            return response()->json(['error' => 'Sorry roll_no is not exist.'], 401);
        }
    }
    
       public function checkAttendance(Request $request, $client)
    {
        changeDB($client);
        $attendanceRecords = StudentAttendance::where('roll_no', $request->input('roll_no'))
            ->where('session', getCurrentSession())
            ->select('created_at', 'attendance_status')
            ->distinct()
            ->get();

        $totalAttendance = $attendanceRecords->count();
        $totalPresent = $attendanceRecords->where('attendance_status', 1)->count();
        $totalAbsent = $attendanceRecords->where('attendance_status', 0)->count();
        $totalLeaves = $attendanceRecords->where('attendance_status', 2)->count();

        $attendanceStatus = $attendanceRecords->map(function ($record) {
            $status = '';
            if ($record->attendance_status == 1) {
                $status = 'present';
            } elseif ($record->attendance_status == 0) {
                $status = 'absent';
            } elseif ($record->attendance_status == 2) {
                $status = 'leave';
            }

            return [
                'date' => $record->created_at->format('d/m/Y'),
                'status' => $status
            ];
        });

        return response()->json([
            'attendance' => $attendanceStatus,
            'totals' => [
                'total_attendance' => $totalAttendance,
                'total_present' => $totalPresent,
                'total_absent' => $totalAbsent,
                'total_leaves' => $totalLeaves,
            ]
        ]);
    }
    
     public function studentTimeTable(Request $request, $client)
    {
        changeDB($client);
       
       $roll_no     = $request->input('roll_no');
       $student     = Student::where('roll_no', $roll_no)->first();
       $classId     = $student->class;
       $sectionId   = $student->section;

    // Retrieve timetable data from the model, grouped by period (start_time, end_time)
        $timetable = Timetable::with(['teacher'])
            ->where('class', $classId)
            ->where('section', $sectionId)
            ->orWhere('is_break', 1)
            ->orderBy('period')
            ->get();

        $periods = [];

        // Loop through the timetable data and organize it
        foreach ($timetable as $entry) {
            // Find if the period already exists in $periods
            $existingPeriodKey = array_search($entry->start_time . $entry->end_time, array_column($periods, 'start_end'));

            // If the period doesn't exist, create a new period entry
            if ($existingPeriodKey === false) {
                $existingPeriodKey = count($periods);

                $periods[$existingPeriodKey] = [
                    'start_time' => $entry->start_time,
                    'end_time'   => $entry->end_time,
                    'is_break'   => $entry->is_break == 0 ? false : true,  // Set to true if this period is a break
                    'classes'    => [
                        'monday'    => [],
                        'tuesday'   => [],
                        'wednesday' => [],
                        'thursday'  => [],
                        'friday'    => [],
                        'saturday'  => [],
                    ],
                    'start_end' => $entry->start_time . $entry->end_time  // Helper to match periods
                ];
            }

            // Append the class data under the correct day
            $day = strtolower($entry->day); // Convert day to lowercase to match 'monday', 'tuesday', etc.
            $teacherName = $entry->teacherDetail ? getFullName($entry->teacherDetail->first_name, $entry->teacherDetail->middle_name, $entry->teacherDetail->last_name) : '';
            $periods[$existingPeriodKey]['classes'][$day][] = [
                'class'    => $entry->class,
                'section'  => $entry->section,
                'subject'  => $entry->subjectDetail ? $entry->subjectDetail->subject_name : '',
                'teacher'  => $entry->teacherDetail ? $teacherName : '',  // Use teacher relationship to fetch teacher id or fallback to staff_id
            ];
        }

        // Remove the helper key 'start_end' before returning the result
        foreach ($periods as &$period) {
            unset($period['start_end']);
        }

        // Return the response in JSON format
        return response()->json([
            'periods' => $periods
        ]);
    }
    
public function studentExamList(Request $request, $client)
{
    changeDB($client);

    $roll_no = $request->input('roll_no');

    $student = Student::where('roll_no', $roll_no)
        ->whereNull('deleted_at')
        ->first();

    if (!$student) {
        return response()->json([
            'status' => false,
            'message' => 'Student not found'
        ], 404);
    }

    $class   = trim($student->class);
    $section = trim($student->section);
    $medium  = trim($student->medium);
    $stream  = trim($student->stream);
    $side    = trim($student->side);
    $board    = trim($student->board);

    $currentSession = getCurrentSession();

    $exams = Exam::where('session', $currentSession)
        ->where('status', 'ACTIVE')

        // ✅ CLASS MATCH (CSV + ALL)
        ->where(function ($q) use ($class) {
            $q->whereRaw("FIND_IN_SET(?, REPLACE(for_classes,' ',''))", [$class])
              ->orWhere('for_classes', 'ALL');
        })

        // ✅ SECTION MATCH
        ->where(function ($q) use ($section) {
            $q->where('section', $section)
              ->orWhere('section', 'ALL');
        })

        // ✅ MEDIUM MATCH
        ->where(function ($q) use ($medium) {
            $q->where('medium', $medium)
              ->orWhere('medium', 'ALL');
        })

        // ✅ STREAM MATCH
        ->where(function ($q) use ($stream) {
            $q->where('stream', $stream)
              ->orWhere('stream', 'ALL');
        })

        // ✅ SIDE MATCH
        ->where(function ($q) use ($side) {
            $q->where('side', $side)
              ->orWhere('side', 'ALL');
        })
        
         // ✅ SIDE MATCH
        ->where(function ($q) use ($board) {
            $q->where('board', $board)
              ->orWhere('board', 'ALL');
        })


        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json([
        'status'  => true,
        'student' => [
            'roll_no' => $student->roll_no,
            'name'    => $student->student_full_name,
            'class'   => $student->class,
            'section' => $student->section,
            'medium'  => $student->medium,
            'stream'  => $student->stream,
            'side'    => $student->side,
        ],
        'exam_count' => $exams->count(),
        'exams' => $exams
    ]);
}


    
   public function getMarks(Request $request, $client)
    {
        changeDB($client);

        $request->validate([
            'class' => 'required',
            'section' => 'required',
            'session' => 'required',
            'exam'    => 'required',
        ]);
      
        // Get distinct subjects for the selected class and session
        $subjects = ExamMark::where([
            'class' => $request->class,
            'session' => $request->session,
        ])->pluck('subject_name')->unique();
        
      

        $exams = null;
        if ($request->exam === 'ALL') {
            // Get exam marks for the class & session with related exam
            $tempExam = ExamMark::with('exam')
                ->where('class', $request->class)
                ->where('session', $request->session)
                ->get();
        } else {
            $tempExam = ExamMark::with('exam')
                ->where('class', $request->class)
                ->where('session', $request->session)
                ->whereHas('exam', function ($query) use ($request) {
                    $query->where('exam_slug', $request->exam);
                })
                ->get();
        }
           
        // Step 1: Extract related exams using the relationship
        $examCollection = $tempExam
            ->pluck('exam') // extract related Exam models
            ->filter() // remove nulls
            ->unique('exam_slug'); // keep unique exams by slug

        // Step 2: Separate arrays
        $exams = $examCollection->pluck('exam_slug')->values()->toArray();
        $examNames = $examCollection->pluck('exam_name')->values()->toArray();

        // Fetch student marks with eager loading
        $marks = ExamMark::where([
            'class' => $request->class,
            'section' => $request->section,
            'session' => $request->session,
        ])->with('student') // Load student data
            ->get()
            ->groupBy(['roll_no', 'exam_slug']);

        // Fetch max marks per exam and subject
        $maxMarks = ExamMark::where([
            'class' => $request->class,
            'session' => $request->session,
        ])->get(['exam_slug', 'subject_name', 'theory_max_marks', 'practical_max_marks'])
            ->groupBy('exam_slug') // Group by exam
            ->map(function ($exam) {
                return $exam->keyBy('subject_name'); // Key subjects inside each exam
            });

            // Extract student names from loaded data
        $students = ExamMark::where([
            'class' => $request->class,
            'section' => $request->section,
            'session' => $request->session,
        ])->with('student') // Load student model
            ->get()
            ->mapWithKeys(function ($examMark) {
                return [$examMark->roll_no => $examMark->student->full_name ?? 'Unknown'];
            });


       


        return response()->json([
            'subjects' => $subjects,
            'exams' => $exams,
            'exams_names' => $examNames,
            'marks' => $marks,
            'max_marks' => $maxMarks,
            'students' => $students, // Include student names
        ]);
    }
    
    public function storeStudent(Request $request, $client)
{
    try {
        changeDB($client);

        $data = $request->validate([
            'pic'                       => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:50000',
            'admission_date'            => 'nullable|date',
            'student_full_name'         => 'required|string|max:255',
            'gender'                    => 'required|string|in:M,F,O',
            'adhar_no'                  => 'nullable|string|max:255',
            'dob'                       => 'nullable|date',
            'class'                     => 'required|string|max:255',
            'section'                   => 'required|string|max:255',
            'side'                      => 'nullable|string|max:255',
            'stream'                    => 'nullable|string|max:255',
            'medium'                    => 'nullable|string|max:255',
            'pen_no'                    => 'nullable|string|max:255',
            'sr_no'                     => 'nullable|string|max:255',
            'u_dise_no'                 => 'nullable|string|max:255',
            'apaar_id'                  => 'nullable|string|max:255',
            'father_name'               => 'nullable|string|max:255',
            'mother_name'               => 'nullable|string|max:255',
            'father_contact'            => 'nullable|string|regex:/^[0-9]{10}$/',
            'father_email'              => 'nullable|email|max:255',
            'father_adhar_no'           => 'nullable|string|max:255',
            'mother_aadhar_no'          => 'nullable|string|max:255',
            'category'                  => 'nullable|string|in:GEN,SC,ST,EWS,OTH,OBC',
            'religion'                  => 'nullable|string|in:HINDU,MUSLIM,CHRISTIAN,SIKHS,BODH,JAIN,OTH',
            'group'                     => 'nullable|string|max:255',
            'blood_group'               => 'nullable|string',
            'address'                   => 'nullable|string|max:255',
            'district'                  => 'nullable|string|max:255',
            'state'                     => 'nullable|string|max:255',
            'pin_code'                  => 'nullable|string|max:255',
            'father_occupation'         => 'nullable|string|max:255',
            'registration_type'         => 'nullable|string|in:REGULAR,PRIVATE',
            'nationality'               => 'nullable|string|max:255',
            'cast'                      => 'nullable|string|max:255',
            'alternate_mobile_no'       => 'nullable|string|regex:/^[0-9]{10}$/',
            'transport'                 => 'nullable|string|max:255',
            'route'                     => 'nullable|string|max:255',
            'transport_pick_location'   => 'nullable|string|max:255',
            'transport_active_months'   => 'nullable|string|max:255',
            'prev_school'               => 'nullable|string|max:255',
            'prev_school_class'         => 'nullable|string|max:255',
            'previous_class_percentage' => 'nullable|string|max:255',
            
        ]);
        
      

        $names                  = splitFullName($data['student_full_name']);
        $data['first_name']     = $names['first_name'];
        $data['middle_name']    = $names['middle_name'];
        $data['last_name']      = $names['last_name'];

        //$rollNo                 = generateStudentRollNo($client, $data['class']);
         $rollno = generateUniqueID('student',$client);
        
        $data['roll_no']        = $rollno;
        $data['session']        = getCurrentSession();
        $school  = getSchool($client);
   if ($request->hasFile('pic')) {
    $schoolLogo = $request->file('pic');
    $processedImageData = resizeAndCompressImage($schoolLogo); // Your image processing logic

    // Define the relative storage path
    $relativePath = 'storage/' . $school->slug . '/students/';
    $picName = $data['roll_no'] . '.' . $schoolLogo->getClientOriginalExtension();
    $fullPath = $relativePath . $picName;

    // Check and create the directory if it doesn't exist
    if (!file_exists($relativePath)) {
        mkdir($relativePath, 0755, true);
    }

    // Save the file
    file_put_contents($fullPath, $processedImageData);

    // Save the path to the database
    $data['pic'] = $fullPath;
}


        $student = Student::create($data);

        return response()->json($student, 201);

    } catch (ValidationException $e) {
      
        return response()->json([
            'error' => 'Validation failed',
            'messages' => $e->errors()
        ], 422);

    } catch (Exception $e) {

      //  Log::error('Unexpected error: ' . $e->getMessage());
        return response()->json([
            'error' => 'Unexpected error',
            'message' => $e->getMessage()
        ], 500);
    }
}

 public function getConstantValues(Request $request, $client)
    {
         changeDB($client);
        // Load config constants
        $dbExamTypes = \App\Models\ExamType::getFormattedExamTypes();

        // 3. Pehle se maujood constants load karein
        $constants = config('constants');

        // 4. Manual Merge karein taaki purane constants bhi rahein aur naya data bhi jud jaye
        $constants['Exam_TYPE'] = $dbExamTypes;

        // Load subjects from DB
        $subjects = Subject::all();
        $classes  = SchoolClass::all();
        $feesTypes  = FeeType::all();
     

        // Merge into one response
        return response()->json([
            'constants' => $constants,
            'subjects' => $subjects,
            'classes' => $classes,
            'feesTypes' => $feesTypes
        ],200);
    }
    
    public function updateStudentRecordApp(Request $request, $client)
{
    try {
        // Switch database based on client
        changeDB($client);

        // Validate request
        $data = $request->validate([
            'roll_no'           => 'required|string|max:255',
            'class_roll_no'     => 'nullable|string|max:255',
            'admission_date'    => 'nullable|date',
            'student_full_name' => 'required|string|max:255',
            'gender'            => 'required|string|in:M,F,O',
            'adhar_no'          => 'nullable|string|max:255',
            'dob'               => 'nullable|date',
            'class'             => 'required|string|max:255',
            'section'           => 'required|string|max:255',
            'side'              => 'nullable|string|max:255',
            'stream'            => 'nullable|string|max:255',
            'medium'            => 'nullable|string|max:255',
            'pen_no'            => 'nullable|string|max:255',
            'sr_no'             => 'nullable|string|max:255',
            'u_dise_no'         => 'nullable|string|max:255',
            'apaar_id'          => 'nullable|string|max:255',
            'father_name'       => 'nullable|string|max:255',
            'mother_name'       => 'nullable|string|max:255',
            'father_contact'    => 'nullable|string|regex:/^[0-9]{10}$/',
            'father_email'      => 'nullable|email|max:255',
            'father_adhar_no'   => 'nullable|string|max:255',
            'mother_aadhar_no'  => 'nullable|string|max:255',
            'category'          => 'nullable|string|in:GEN,SC,ST,EWS,OTH,OBC',
            'religion'          => 'nullable|string|in:HINDU,MUSLIM,CHRISTIAN,SIKHS,BODH,JAIN,OTH',
            'group'             => 'nullable|string|max:255',
            'blood_group'       => 'nullable|string',
            'address'           => 'nullable|string|max:255',
            'district'          => 'nullable|string|max:255',
            'state'             => 'nullable|string|max:255',
            'pin_code'          => 'nullable|string|max:255',
            'father_occupation' => 'nullable|string|max:255',
            'registration_type' => 'nullable|string|in:REGULAR,PRIVATE',
            'nationality'       => 'nullable|string|max:255',
            'cast'              => 'nullable|string|max:255',
            'alternate_mobile_no' => 'nullable|string|regex:/^[0-9]{10}$/',
            'updated_by'        => 'required|string|max:255',
            'subjects_group'    => 'nullable|array',       // Must be array or null
            'subjects_group.*'  => 'string',             // Each item must be string
        ]);

        // Find student
        $student = Student::where('roll_no', $data['roll_no'])->firstOrFail();

        // Split full name into first, middle, last
        $names = splitFullName($data['student_full_name']);
        $data['first_name']  = $names['first_name'];
        $data['middle_name'] = $names['middle_name'];
        $data['last_name']   = $names['last_name'];

        // Handle subjects_group
        if (!empty($data['subjects_group'])) {
            $student->subjects_group = json_encode($data['subjects_group']);
        } else {
            // Call allot function if subjects_group is empty
            allotSubjectToStudent(
                $data['class'],
                $data['section'],
                $data['stream'] ?? null,
                $data['side'] ?? null,
                $student
            );
           // $student->subjects_group = json_encode([]); // store empty array
        }

        // Update other student fields
        $updateFields = $data;
        unset($updateFields['subjects_group']); // Already handled
        $student->update($updateFields);

        return response()->json([
            'success' => true,
            'student' => $student,
        ], 200);

    } catch (ValidationException $e) {
        return response()->json([
            'error' => 'Validation failed',
            'messages' => $e->errors(),
        ], 422);

    } catch (\Exception $e) {
        dd($e->getMessage());
        return response()->json([
            'error' => 'Unexpected error',
            'message' => $e->getMessage(),
        ], 500);
    }
}


 function todayTracking(Request $request, $client)
    {
      changeDB($client);
        $query = LocationTracker::query();

        // ✅ Filter by emp_code (if provided)
        if ($request->filled('emp_code')) {
            $query->where('emp_code', $request->emp_code);
        }

        // ✅ Handle date filtering logic
        if ($request->filled('date')) {
            $date = strtolower($request->date);

            if ($date === 'all') {
                // No date filter — return everything
                $records = $query->get();
            } else {
                // Specific date (e.g. 2025-10-05)
                $records = $query->whereDate('created_at', $date)->get();
            }

        } else {
            // Default: today's records
            $records = $query->whereDate('created_at', Carbon::today())->get();
            $date = Carbon::today()->toDateString();
        }

        return response()->json([
            'status' => 'success',
            'date' => $request->date ?? 'today',
            'emp_code' => $request->emp_code ?? 'all',
            'count' => $records->count(),
            'data' => $records
        ]);
    }
    
    function deleteAllTracking(Request $request,$client)
    {
         changeDB($client);
        // Delete all records
        LocationTracker::truncate();
    
        return response()->json([
            'status' => 'success',
            'message' => 'All location tracker data has been deleted successfully.'
        ]);
    }
    
      public function examListByClass(Request $request, $client)
    {
  
         changeDB($client);
        $exam_records = getExamList($request->session, $request->class, $request->medium);
        return response()->json(["data"=>$exam_records]);
    }




    public function studentListWithCompleteInfoForAdmitCard($client, Request $request)
{
    changeDB($client);

    $class = $request->input('class');
    $section = $request->input('section'); // Do not default to 'A', leave it null
    $side = $request->input('side'); // Do not default to 'A', leave it null
    $stream = $request->input('stream'); // Do not default to 'A', leave it null
    $medium = $request->input('medium'); // Do not default to 'A', leave it null
    // dd($class,   $section , $stream,  $medium, $side);
   $class_roll_no = $request->input('class_roll_no');   // ➕ added
   $students = Student::where('class', $class)
    ->when($section && strtolower($section) !== 'all', function ($q) use ($section) {
        return $q->where('section', $section);
    })
    ->when($side && strtolower($side) !== 'all', function ($q) use ($side) {
        return $q->where('side', $side);
    })
    ->when($stream && strtolower($stream) !== 'all', function ($q) use ($stream) {
        return $q->where('stream', $stream);
    })
    ->when($medium && strtolower($medium) !== 'all', function ($q) use ($medium) {
        return $q->where('medium', $medium);
    })
    ->when(!empty($class_roll_no), function ($q) use ($class_roll_no) {
        return $q->where('class_roll_no', $class_roll_no);
    })
    ->get();




    // Check if students exist
    if ($students->isEmpty()) {
        return response()->json(['message' => 'fail'], 404);
    }

    // Add additional attributes to each student
    $students = $students->map(function ($student) {
        $student->full_name = getFullName($student->first_name, $student->middle_name, $student->last_name);
        $student->feesInfo  = getStudentFeesByRollNo($student->roll_no,['ALL']);//(new ReportController)->getSingleStudentFeesInfo($student);
        $student->class     = $student->schoolClass->class_name;
        $student->className     = $student->schoolClass->class_slug;
        return $student;
    });
    
    //dd($students[0]->feesInfo['due_fees']);

    return response()->json([
        'message' => 'success',
        'students' => $students
    ], 200);
}


public function studentListForTransportAttendance($client, Request $request)
{
    changeDB($client);
    $staff_id = $request->input('staff_id');

    
    // Check if the staff is the class teacher of a specific class and section
    $staff = Staff::where('staff_id', $staff_id)
                ->first();

    if ($staff) {
        // Fetch students based on class and section
        $students = Student::where('transport', 'YES')
            ->get();

        // Check if students exist
        if ($students->isEmpty()) {
            return response()->json(['message' => 'No students found'], 404);
        }

        // Add additional attributes to each student
        $students = $students->map(function ($student) {
            
            $data = getStudentFeesByRollNo($student->roll_no,['TRANSPORT_FEES']);
            $student->full_name = getFullName($student->first_name, $student->middle_name, $student->last_name);
            $student->class = $student->schoolClass->class_name;
            $student->balance_fees = $data['due_fees'];
            return $student;
        });

        // Sort the students by class_roll_no (integer) and then by full_name (string)
        $students = $students->sort(function ($a, $b) {
            // Sort by class_roll_no (integer)
            $rollCompare = intval($a->class_roll_no) <=> intval($b->class_roll_no);
            if ($rollCompare !== 0) {
                return $rollCompare;
            }
            // Sort by full_name (string)
            return strcmp($a->full_name, $b->full_name);
        });

        return response()->json([
            'message' => 'success',
            'students' => $students->values() // Ensure consistent indexing
        ], 200);
    }

    // Staff does not exist or is not active
    return response()->json(['message' => 'Access denied: You are not authorized to take attendance for this class. Please contact the administrator for assistance.'], 404);
}



public function submitTransportStudentAttendance(Request $request, $client)
{
    changeDB($client);

    // ✅ Validate request
    $request->validate([
        'roll_numbers' => 'required|array',
        'roll_numbers.*' => 'required|string',
        'absent_roll_numbers' => 'required|array',
        'absent_roll_numbers.*' => 'required|string',
    ]);

    $presentRollNumbers = $request->input('roll_numbers');
    $absentRollNumbers  = $request->input('absent_roll_numbers');
    $today = now()->toDateString();

    // ✅ Handle Present Students
    foreach ($presentRollNumbers as $rollNumber) {
        $student = Student::where('roll_no', $rollNumber)->first();
        if (!$student) continue;

        $attendance = TransportStudentAttendance::where('roll_no', $rollNumber)
            ->whereDate('created_at', $today)
            ->first();

        if ($attendance) {
            // 🔁 Update existing record
            $attendance->attendance_status = true;
            $attendance->updated_at = now();
            $attendance->save();
        } else {
            // 🆕 Create new record
            TransportStudentAttendance::create([
                'roll_no' => $rollNumber,
                'name' => getFullName($student->first_name, $student->middle_name, $student->last_name),
                'class' => $student->schoolClass->class_name,
                'section' => $student->section,
                'session' => getCurrentSession(),
                'attendance_status' => true,
            ]);
        }
    }

    // ✅ Handle Absent Students
    foreach ($absentRollNumbers as $rollNumber) {
        $student = Student::where('roll_no', $rollNumber)->first();
        if (!$student) continue;

        $attendance = TransportStudentAttendance::where('roll_no', $rollNumber)
            ->whereDate('created_at', $today)
            ->first();

        if ($attendance) {
            // 🔁 Update existing record
            $attendance->attendance_status = false;
            $attendance->updated_at = now();
            $attendance->save();
        } else {
            // 🆕 Create new record
            TransportStudentAttendance::create([
                'roll_no' => $rollNumber,
                'name' => getFullName($student->first_name, $student->middle_name, $student->last_name),
                'class' => $student->schoolClass->class_name,
                'section' => $student->section,
                'session' => getCurrentSession(),
                'attendance_status' => false,
            ]);
        }
    }

    return response()->json(['message' => 'Attendance submitted successfully'], 200);
}



public function updateReminder(Request $request, $client)
{
    changeDB($client);

    $request->validate([
        'roll_no' => 'required',
        'last_reminder_date' => 'nullable',
        'next_reminder_date' => 'nullable',
        'last_remark' => 'nullable|string'
    ]);

    try {
        $student = Student::where('roll_no', $request->roll_no)->firstOrFail();

        // Flutter se dd/mm/yyyy format aa raha hai, use MySQL format (yyyy-mm-dd) mein convert karein
        $lastDate = $request->last_reminder_date 
            ? Carbon::createFromFormat('d/m/Y', $request->last_reminder_date)->format('Y-m-d') 
            : null;

        $nextDate = $request->next_reminder_date 
            ? Carbon::createFromFormat('d/m/Y', $request->next_reminder_date)->format('Y-m-d') 
            : null;

        $student->update([
            'last_reminder_date' => $lastDate,
            'next_reminder_date' => $nextDate,
            'reminder_remark' => $request->last_remark,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Reminder updated successfully'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
}


public function getSchoolInfo(Request $request, $client)
{
    changeDBToBaseClient();
    
    // Fetch the school by slug
    $school = School::where('slug', $client)->first();

    if (!$school) {
        return response()->json(['error' => 'School not found'], 404);
    }

    // Ensure the DB connection is switched if necessary
    // Note: I used $client here as $slug was undefined in your snippet
    changeDB($client); 

     return response()->json([
            'status' => 'success',
            'school' => $school
        ], 200);
}

public function getSubjects(Request $request, $client)
{
    // Switch database context
    changeDB($client);

    $query = ClassSubjectAllocation::query();

    // 1. Handle Class Filtering (with "ALL" check)
    if ($request->has('classes')) {
        $classes = is_array($request->classes) ? $request->classes : [$request->classes];
        
        // If the array contains 'ALL', we don't apply the whereIn filter
        if (!in_array('ALL', $classes) && !in_array('all', $classes)) {
            $query->whereIn('class_slug', $classes);
        }
    }

    // 2. Standard Filters (with "ALL" check)
    
    // Medium Filter
    if ($request->filled('medium') && strtoupper($request->medium) !== 'ALL') {
        $query->where('medium', $request->medium);
    }

    // Stream Filter
    if ($request->filled('stream') && strtoupper($request->stream) !== 'ALL') {
        $query->where('stream', $request->stream);
    }
    
    // Side Filter
    if ($request->filled('side') && strtoupper($request->side) !== 'ALL') {
        $query->where('side', $request->side);
    }

    // 3. Optimized Data Retrieval
    // distinct() ensures we don't get duplicates if multiple classes share a subject
    $subjects = $query->select('subject_name', 'subject_slug')
                      ->distinct()
                      ->orderBy('sort_order', 'asc')
                      ->orderBy('subject_name', 'asc') 
                      ->get();

    return response()->json($subjects);
}


}





