<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use Illuminate\Support\Facades\File;
use App\Models\Staff;
use App\Models\User;
use App\Models\StaffConfiguration;
use App\Models\EmpAttendance;
use Illuminate\Support\Facades\DB;
use App\Models\SchoolAcademicCalendar;
use Carbon\Carbon;
use App\Models\StaffSchoolTimingSetting;
use App\Models\StaffLeaveSetting;
use App\Models\SalarySheet;
class SchoolStaffController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function show($client, $id)
    {

        $staff         = Staff::where('staff_id', $id)->first();
        $schoolclasses = SchoolClass::all();
        $posts         = StaffConfiguration::all();
        $states        = config('constants.STATES', []);
        $yesnooptions  = config('constants.YES_NO_OPTION', []);
        $genders       = config('constants.GENDER', []);
        $religions     = config('constants.RELIGION', []);
        $bloodgroups   = config('constants.BLOOD_GROUP', []);
        $categories    = config('constants.CATEGORY', []);
        $sections      = config('constants.SECTIONS', []);
        $qalifications = config('constants.QUALIFICATION', []);
        $payrolls      = config('constants.PAY_ROLL', []);
        $subjects      = config('constants.SUBJECTS', []);
        return view('dashboard.staff.show', compact([
            'client',
            'staff',
            'states',
            'yesnooptions',
            'genders',
            'religions',
            'bloodgroups',
            'categories',
            'sections',
            'posts',
            'subjects',
            'qalifications',
            'payrolls',
            'schoolclasses'
        ]));
    }

    /**
     * Update a Student Record
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateStaffRecord(Request $request)
    {

       try {
        $data = $request->validate([
                'staff_id'                   => 'required|string|max:255',
                'first_name'                 => 'required|string|max:255',
                'last_name'                  => 'nullable|string|max:255',
                'middle_name'                => 'nullable|string|max:255',
                'gender'                     => 'required|string|in:M,F,O',
                'category'                   => 'nullable|string|in:GEN,OBC,SC,ST,EWS,OTH',
                'dob'                        => 'nullable|date',
                'religion'                   => 'nullable|string|in:HINDU,MUSLIM,CHRISTIAN,SIKHS,BODH,JAIN,OTH',
                'blood_group'                => 'nullable|string',
                'adhar_no'                   => 'nullable|string|max:255',
                'address'                    => 'nullable|string|max:255',
                'district'                   => 'required|string|max:255',
                'state'                      => 'required|string|max:255',
                'email'                      => 'required|email|max:255',
                'contact_no'                 => 'nullable|string|regex:/^[0-9]{10}$/',
                'extra_qualification'        => 'nullable|string|max:255',
                'experience'                 => 'nullable|string|max:255',
                'bank_name'                  => 'nullable|string|max:255',
                'bank_branch_name'           => 'nullable|string|max:255',
                'bank_account_no'            => 'nullable|string|max:255',
                'bank_branch_ifsc_code'      => 'nullable|string|max:255',
                'nationality'                => 'nullable|string|max:255',
                'pan_no'                     => 'nullable|string|max:255',
                'subject_expertise'          => 'nullable|array',
                'father_name'                => 'nullable|string|max:255',
                'mother_name'                => 'nullable|string|max:255',
                'joining_date'               => 'nullable|string|max:255',
                'post'                       => 'required|string|max:255',
                'salary'                     => 'required|string|max:255',
                'staff_pay_roll_type'        => 'required|string|max:255',
                'lastQualification'          => 'required|string|max:255',
                'biomatric_id'               => 'nullable|string|max:255',
                'class_teacher_of'           => 'nullable|array',
                'section'                    => 'nullable|string|max:255',
                'can_access_app'             => 'required|string|in:YES,NO',
                'can_edit_student'           => 'required|string|in:YES,NO',

            ]);


            // Search for a student with the given roll_no
            $staff = Staff::where('staff_id', $data['staff_id'])->first();
            $user  = User::where('staff_id', $data['staff_id'])->first();
            $searchCriteria = ['email' => $data['email']];
            if ($staff) {
                $data['expertInSubjects']  = implode(',', $request->input('subject_expertise',[]));
                $result = $staff->update($data);
                if( $result)
                    {
                    $dataToUpdate  = [
                        'name'              => getFullName($data['first_name'],$data['middle_name'],$data['last_name']),
                        'job_title'         => $data['post'],
                        'active_status'     => 'ACTIVE',
                        'email'             => $data['email'],
                        'password'          => $user ? $user->password : Hash::make('98765'), // Always hash passwords
                        'staff_id'          => $staff->staff_id,
                        'pic'               => $staff->pic
                    ];
                    // If the record exists, update it; otherwise, create a new one
                    $user = User::updateOrCreate($searchCriteria, $dataToUpdate);
                }
            }



            return response()->json(['message' => 'Update Staff successfully'], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors
            return response()->json([
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422); // 422 Unprocessable Entity

        } catch (\Exception $e) {
            // Handle general exceptions or other errors
            return response()->json([
                'message' => 'An error occurred while processing the request',
                'error' => $e->getMessage() // Only for debugging purposes, not recommended for production
            ], 500); // 500 Internal Server Error
        }

    }

    public function staffApprovalPanel($client)
    {
        // Fetch staff records with specific active statuses
        $pendingStaff = Staff::whereIn('active_status', ['PENDING_FOR_PRINCIPAL', 'PENDING_FOR_ADMIN'])->get();
        // Fetch staff records with specific active statuses
        $activeStaff = Staff::whereIn('active_status', ['ACTIVE'])->get();

        $inactiveStaff = Staff::whereIn('active_status', ['INACTIVE'])->get();
        return view('dashboard.staff_approval.changeStaffStatus', compact(['client','pendingStaff','activeStaff','inactiveStaff']));
    }

    public function updateStatus($client, $id)
    {


        $staff = Staff::findOrFail($id);
        // Generate password based on date of birth
        $dobPassword = date('Ymd', strtotime($staff->dob));
        $flag = 0;
        // Toggle the active status
        // dd(auth()->user()->job_title === 'ADMIN' ,$staff->active_status === 'PENDING_FOR_PRINCIPAL' , $staff->active_status === 'PENDING_FOR_ADMIN');
        if(auth()->user()->job_title === 'ADMIN' && ($staff->active_status === 'PENDING_FOR_PRINCIPAL' || $staff->active_status === 'PENDING_FOR_ADMIN'))
        {
            $staff->active_status = 'ACTIVE';

            $user = User::updateOrCreate(
                ['email' => $staff->email], // Assuming email is the identifier, adjust based on your data structure
                [
                    'name'          => $staff->full_name,
                    'password'      => Hash::make($dobPassword),
                    'pic'           => $staff->pic,
                    'job_title'     => $staff->post,
                    'active_status' => 'ACTIVE',
                    'email'         => $staff->email,
                    'updated_by'    => auth()->user()->id,
                    'staff_id'      => $staff->id
                    // Add other user fields as needed
                ]
            );
        }
        else if(auth()->user()->job_title === 'PRINCIPAL' && ($staff->active_status === 'PENDING_FOR_PRINCIPAL'))
        {
            $staff->active_status = 'PENDING_FOR_ADMIN';
        }

        $staff->save();

        return redirect()->route('staff_approval_setting', ['client' => $client])->with('success', 'Status updated successfully.');
    }

    public function generateStaffSalarySheet($client)
    {
        $staffs                   = Staff::where('active_status', 'ACTIVE')->get();
        $months                   = config('constants.MONTHS', []);
        $leaveSettings            = StaffLeaveSetting::where('session', getCurrentSession())->first();
        $selectedConsdFullLeave   = $leaveSettings->allowed_full_day_per_month_leave;
        $selectedConsdHalfLeave   = $leaveSettings->allowed_half_day_per_month_leave;
        return view('dashboard.staff.generate_staff_salslip', compact([
            'client',
            'staffs',
            'months',
            'selectedConsdFullLeave',
            'selectedConsdHalfLeave'
        ]));
    }

    public function getAttendanceByMonth($client,Request $request)
    {
        // Ensure $month is a valid integer between 1 and 12
        $data                      = $request->all();
        $salarySheets              = null;
        $totalPaybleSalaryForMonth = null;



        if($data['empid'] !=='ALL')
        {
        // Fetch staff records where empid is a specific value and salary is not null
        $staff      = Staff::where('staff_id', $data['empid'])
        ->whereNotNull('salary')
        ->first();
        $salarySheet= calCulateSalarySheetForEmployee($data);
        }
        else
        {
            //Generate Salary Sheet For All
            $staffs        = Staff::where('active_status', 'ACTIVE')->get();
            // Iterate over the staff collection
            foreach ($staffs as $staff) {
                $tempData  = [
                     'empid'                => $staff->staff_id,
                     'ConsdFullLeave'       => $data['ConsdFullLeave'],
                     'ConsdHalfLeave'       => $data['ConsdHalfLeave'],
                     'full_day_cut_salary'  => $data['full_day_cut_salary'],
                     'half_day_cut_salary'  => $data['half_day_cut_salary'],
                     'month'                => $data['month']
                ];
              $empSalarySheet = calCulateSalarySheetForEmployee($tempData);

              $record = [
              'emp_id'                                =>$staff->staff_id,
              'for_month'                             =>$data['month'],
              'for_year'                              =>getCurrentYear(),
              'total_taken_leaves'                    =>$empSalarySheet['totalLeaveCount'],
              'total_working_days'                    =>$empSalarySheet['totalWorkingCount'],
              'total_holidays'                        =>$empSalarySheet['totalHolidayCount'],
              'total_full_days'                       =>$empSalarySheet['totalFullDayCount'],
              'total_half_days'                       =>$empSalarySheet['totalHalfDayCount'],
              'total_full_days_salary'                =>$empSalarySheet['salSlip']['fullDaySalary'],
              'considerable_full_days_salary'         =>$empSalarySheet['salSlip']['totalConsiderableFullDaySal'],
              'considerable_half_days_salary'         =>$empSalarySheet['salSlip']['totalConsiderableHalfDaySal'],
              'cut_salary_for_full_days'              =>$empSalarySheet['salSlip']['totalCutSalaryForFullLeave'],
              'cut_salary_for_half_days'              =>$empSalarySheet['salSlip']['totalCutSalaryForHalfLeave'],
              'total_pay_salary'                      =>$empSalarySheet['salSlip']['totalSalary'],
              'per_day_salary'                        =>$empSalarySheet['salSlip']['perDaySalary'],
              'granted_salary'                        =>$staff->salary,
              'add_by'                                =>auth()->user()->id
              ];

              $currentYear = getCurrentYear();
              // Update or create a record based on emp_id, for_month, and for_year
              SalarySheet::updateOrCreate(
                [
                    'emp_id' => $staff->staff_id,
                    'for_month' => $data['month'],
                    'for_year' => $currentYear],
                $record
              );

            }

            $salarySheets               = SalarySheet::with('staff')
                                            ->where('for_month','=',$data['month'])
                                            ->where('for_year','=',$currentYear)
                                            ->get();

            $totalPaybleSalaryForMonth  = SalarySheet::where('for_month', $data['month'])->sum('total_pay_salary');
            $totalDays                  = getNoOfDaysInMonth(getCurrentYear(),$data['month']);
            $totalSalaryOfAllEmployee   = Staff::where('active_status', 'ACTIVE')
                                            ->select(DB::raw('SUM(CASE WHEN staff_pay_roll_type = "DAILY" THEN salary * '.$totalDays.' ELSE salary END) AS total_salary'))
                                            ->value('total_salary');
        }

        changeDBToBaseClient();
        $school     = School::where('slug','=',$client)->first();
        changeDB($client);

        return redirect()->route('generateSalary',['client' => $client])->with(
            [
                'attendance'                         => $salarySheet['attendance'] ?? null,
                'totalLeaveCount'                    => $salarySheet['totalLeaveCount'] ?? null,
                'totalWorkingCount'                  => $salarySheet['totalWorkingCount'] ?? null,
                'totalHolidayCount'                  => $salarySheet['totalHolidayCount'] ?? null,
                'totalHalfDayCount'                  => $salarySheet['totalHalfDayCount'] ?? null,
                'totalFullDayCount'                  => $salarySheet['totalFullDayCount'] ?? null,
                'totalFullDayWithSunCount'           => $salarySheet['totalFullDayWithSunCount'] ?? null,
                'selectedEmpid'                      => $data['empid'],
                'selectedMonth'                      => $data['month'],
                'selectedConsdFullLeave'             => $data['ConsdFullLeave'],
                'selectedConsdHalfLeave'             => $data['ConsdHalfLeave'],
                'selectedCutFullLeave'               => $data['full_day_cut_salary'],
                'selectedCutHalfLeave'               => $data['half_day_cut_salary'],
                'salSlip'                            => $salarySheet['salSlip'] ?? null,
                'selectedStaff'                      => $staff,
                'school'                             => $school,
                'salarySheets'                       => $salarySheets,
                'totalPaybleSalaryForMonth'          => $totalPaybleSalaryForMonth,
                'totalSalaryOfAllEmployee'           => $totalSalaryOfAllEmployee ?? null
            ]);
        }

    public function changePassword(Request $request, $client)
        {


                    return view('Auth.change_password', compact('client'));
        }
    public function updatePassword(Request $request, $client)
        {
                    // Validate the form input
                    $request->validate([
                        'current_password' => 'required',
                        'new_password' => 'required', // Adjust the minimum password length as needed
                        'confirm_password' => 'required|same:new_password',
                    ]);

                    // Find the authenticated user
                    $user = auth()->user(); // Assuming the user is authenticated

                    // Check if the current password matches the user's actual password
                    if (!Hash::check($request->current_password, $user->password)) {
                        return redirect()->back()->with('error', 'Current password is incorrect.');
                    }

                    // Update the user's password
                    $user->password = Hash::make($request->new_password);
                    $user->save();

                    return redirect()->back()->with('success', 'Password updated successfully.');
        }

        public function updateStaffPic(Request $request, $client)
        {

            try {

                $validator = Validator::make($request->all(), [
                    'pic'                        => 'required|mimes:jpeg,png,jpg,gif,svg|max:100',
                    'staff_id'                   => 'required|string|max:255',
                ]);
                if ($validator->fails()) {
                  //  dd($validator->errors());
                  return redirect()->back()->withErrors($validator)->withInput($request->all());
                }

                $data = $validator->validated();

                        // Search for a student with the given roll_no
                $staff = Staff::where('staff_id', $data['staff_id'])->first();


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
                }


                // Redirect back to the previous screen
                return redirect()->back();
                // $redirectTo = route('add_new_student', ['client' => getCurrentClientName($request->path())]);
                // return redirect($redirectTo)->with('success', 'Student created successfully');
            } catch (\Exception $e) {
                // Handle any other exceptions
                return redirect()->back()->with('error', 'Error creating student: ' . $e->getMessage())->withInput($request->all());
            }
        }

           //Student Master View
    public function staffList($client)
    {

        $staffs = Staff::all();

        return view('dashboard.staff.staff_list', compact(
            [
                'client',
                'staffs'
            ]));
    }

    //Staff Master List
    public function staffMasterList($client)
    {

        $staffs = Staff::all();

        return view('dashboard.staff.staff_master_view', compact(
            [
                'client',
                'staffs'
            ]));
    }

       public function showAttendancePage($client, Request $request)
    {

        $staffs                   = Staff::where('active_status', 'ACTIVE')->get();
        $months                   = config('constants.MONTHS', []);
        return view('dashboard.staff.show_attendance_page', compact([
            'client',
            'staffs',
            'months',
        ]));
    }

    public function showAttendance($client, Request $request)
    {

        $uniqueDatesWithStatus = collect();
        $data = $request->all();
        if ($data['empid'] !== 'ALL') {
            $attendance = EmpAttendance::select(
                DB::raw('DATE(time) as date'),
                DB::raw('DATE_FORMAT(MIN(time), "%h:%i %p") as intime'),
                DB::raw('DATE_FORMAT(MAX(time), "%h:%i %p") as outtime'),
                DB::raw('TIMEDIFF(MAX(time), MIN(time)) as duration'),
                DB::raw('"Working Day" as status'), // "W" for database dates
                DB::raw('MAX(staff.staff_id) as staff_id'),
                DB::raw('MAX(staff.first_name) as first_name'), // Aggregation function for first_name
                DB::raw('MAX(staff.middle_name) as middle_name'), // Aggregation function for middle_name
                DB::raw('MAX(staff.last_name) as last_name') // Aggregation function for last_name
            )
                ->leftJoin('staff', 'emp_attendance.empid', '=', 'staff.staff_id') // Join staff table based on empid
                ->where('emp_attendance.empid', $data['empid'])
                ->whereDate('emp_attendance.time', '>=', $data['fromDate']) // Adjusted whereDate
                ->whereDate('emp_attendance.time', '<=', $data['toDate']) // Adjusted whereDate
                ->groupBy(DB::raw('DATE(emp_attendance.time)'))
                ->get();


            foreach ($attendance as $obj) {
                $timingSetting = new StaffSchoolTimingSetting;
                $day_status    = $timingSetting->getTimeStatus($obj->date, $obj->intime, $obj->outtime);
                $uniqueDatesWithStatus->push([
                    'empid'       => $obj->staff_id,
                    'name'        => getFullName($obj->first_name, $obj->middle_name, $obj->last_name),
                    'date'        => $obj->date,
                    'intime'      => $obj->intime, // Blank intime
                    'outtime'     => $obj->outtime, // Blank outtime
                    'duration'    => $obj->duration, // Blank duration
                    'status'      => $obj->status, // "H" for unique dates
                    'day_status'  => $day_status
                ]);
            }
        } else {
            $dates = EmpAttendance::select(DB::raw('DISTINCT DATE(time) as date'))
                ->whereBetween('time', [$data['fromDate'], $data['toDate']])
                ->groupBy(DB::raw('DATE(time)')) // Group by date
                ->get()
                ->pluck('date');

            $staffIds = Staff::pluck('staff_id');

            $attendance = collect([]);

            foreach ($dates as $date) {
                foreach ($staffIds as $staffId) {
                    $attendanceRecord = EmpAttendance::select(
                        DB::raw('DATE(time) as date'),
                        DB::raw('DATE_FORMAT(MIN(time), "%h:%i %p") as intime'),
                        DB::raw('DATE_FORMAT(MAX(time), "%h:%i %p") as outtime'),
                        DB::raw('TIMEDIFF(MAX(time), MIN(time)) as duration'),
                        DB::raw('"Working Day" as status'), // "W" for database dates
                        'emp_attendance.empid', // Add empid to select
                        'staff.first_name',
                        'staff.middle_name',
                        'staff.last_name'
                    )
                        ->leftJoin('staff', 'emp_attendance.empid', '=', 'staff.staff_id')
                        ->whereDate('emp_attendance.time', $date)
                        ->where('emp_attendance.empid', $staffId)
                        ->groupBy('emp_attendance.empid', 'date', 'staff.first_name', 'staff.middle_name', 'staff.last_name') // Group by empid, date, and staff names
                        ->get();

                    $attendance = $attendance->concat($attendanceRecord);
                }
            }

            foreach ($attendance as $obj) {
                $timingSetting = new StaffSchoolTimingSetting;
                $day_status    = $timingSetting->getTimeStatus($obj->date, $obj->intime, $obj->outtime);
                $uniqueDatesWithStatus->push([
                    'empid'       => $obj->empid,
                    'name'        => getFullName($obj->first_name, $obj->middle_name, $obj->last_name),
                    'date'        => $obj->date,
                    'intime'      => $obj->intime, // Blank intime
                    'outtime'     => $obj->outtime, // Blank outtime
                    'duration'    => $obj->duration, // Blank duration
                    'status'      => $obj->status, // "H" for unique dates
                    'day_status'  => $day_status
                ]);
            }
        }


        // session()->flash('attendance', $attendance);

        // Redirect back to the previous page with a success message
        return redirect()->back()->with(
            [
                'success'    => 'Attendance records retrieved successfully',
                'attendance' => $uniqueDatesWithStatus,
                'staff_id'   => $data['empid'],
                'fromDate'   => $data['fromDate'],
                'toDate'     => $data['toDate']
            ]
        );
    }


    //Staff Registration Get Method

     public function staffRegistration($client, Request $request)
    {
        $sessions      = config('constants.SESSIONS', []);
        $mediums       = config('constants.MEDIUM', []);
        $sides         = config('constants.SIDE', []);
        $groups        = config('constants.GROUP', []);
        $states        = config('constants.STATES', []);
        $yesnooptions  = config('constants.YES_NO_OPTION', []);
        $genders       = config('constants.GENDER', []);
        $religions     = config('constants.RELIGION', []);
        $bloodgroups   = config('constants.BLOOD_GROUP', []);
        $categories    = config('constants.CATEGORY', []);
        $sections      = config('constants.SECTIONS', []);
        $subjects      = config('constants.SUBJECTS', []);
        $qalifications = config('constants.QUALIFICATION', []);
        $posts         = StaffConfiguration::all();
        $payrolls      = config('constants.PAY_ROLL', []);

        return view('dashboard.staff.add_new_staff', compact(
            [
                'client',
                'sessions',
                'mediums',
                'sides',
                'groups',
                'states',
                'yesnooptions',
                'genders',
                'religions',
                'bloodgroups',
                'categories',
                'sections',
                'subjects',
                'qalifications',
                'posts',
                'payrolls'
            ]
        ));
    }


    public function staffRegistrationStore($client, Request $request)
    {
        DB::beginTransaction(); // Start a transaction

        try {
            $data = $request->validate([
                'pic'                        => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:100',
                'first_name'                 => 'required|string|max:255',
                'last_name'                  => 'required|string|max:255',
                'middle_name'                => 'nullable|string|max:255',
                'gender'                     => 'required|string|in:M,F,O',
                'category'                   => 'required|string|in:GEN,OBC,SC,ST,EWS,OTH',
                'dob'                        => 'required|date',
                'religion'                   => 'required|string|in:HINDU,MUSLIM,CHRISTIAN,SIKHS,BODH,JAIN,OTH',
                'blood_group'                => 'nullable|string',
                'adhar_no'                   => 'required|string|max:255',
                'address'                    => 'required|string|max:255',
                'district'                   => 'required|string|max:255',
                'state'                      => 'required|string|max:255',
                'email'                      => 'required|email|max:255',
                'contact_no'                 => 'required|string|regex:/^[0-9]{10}$/',
                'extra_qualification'        => 'nullable|string|max:255',
                'experience'                 => 'nullable|string|max:255',
                'bank_name'                  => 'nullable|string|max:255',
                'bank_branch_name'           => 'nullable|string|max:255',
                'bank_account_no'            => 'nullable|string|max:255',
                'bank_branch_ifsc_code'      => 'nullable|string|max:255',
                'nationality'                => 'required|string|max:255',
                'pan_no'                     => 'nullable|string|max:255',
                'subject_expertise'          => 'required|array',
                'father_name'                => 'required|string|max:255',
                'mother_name'                => 'required|string|max:255',
                'joining_date'               => 'required|string|max:255',
                'post'                       => 'required|string|max:255',
                'salary'                     => 'required|string|max:255',
                'staff_pay_roll_type'        => 'required|string|max:255',
                'lastQualification'          => 'required|string|max:255',
            ]);

            $staffId = generateUniqueID('staff', $client);

            $picName = null;
            $school  = getSchool($client);
            if ($request->hasFile('pic') && $school) {
                $staffPic = $request->file('pic');
                $picName = $school->slug . '/staffs/' .  $staffId  . '.' . $staffPic->getClientOriginalExtension();
                $path = $staffPic->move('storage/' . $school->slug . '/staffs', $picName);
                $data['pic'] = 'storage/' . $picName;
            } else {
                $data['pic'] = null;
            }

            $data['staff_id']          = $staffId;
            $data['active_status']     = 'PENDING_FOR_PRINCIPAL';
            $data['expertInSubjects']  = implode(',', $request->input('subject_expertise'));
            $data['updated_by']        = auth()->user()->name;
            $data['active_status']     = 'ACTIVE';

            // Create Staff record
            $staff = Staff::create($data);

            // Ensure the staff creation succeeded
            if (!$staff) {
                throw new \Exception("Failed to create staff record.");
            }

            // Create User record
            $user = User::create([
                'name'              => getFullName($staff->first_name, $staff->middle_name, $staff->last_name),
                'job_title'         => $staff->post,
                'active_status'     => 'ACTIVE',
                'email'             => $staff->email,
                'password'          => Hash::make('98765'), // Always hash passwords
                'staff_id'          => $staff->staff_id,
                'pic'               => $staff->pic
            ]);

            // Ensure the user creation succeeded
            if (!$user) {
                throw new \Exception("Failed to create user record.");
            }

            DB::commit(); // Commit the transaction if everything is successful

            return response()->json(['message' => 'Staff added successfully'], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack(); // Rollback transaction in case of validation error
            return response()->json([
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaction in case of other errors
            return response()->json([
                'message' => 'An error occurred while processing the request',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($client,$id)
    {
        // Find the staff member by ID and delete the record
        $staff = Staff::findOrFail($id);
        $staff->delete();
        // Retrieve the updated list of staff members
        $staffs = Staff::all();
        // Redirect to the staff list view with success message and updated staff list
        return redirect()->route('staffMasterList', ['client' => $client])
            ->with([
                'success' => 'Staff member deleted successfully.',
                'staffs' => $staffs
            ]);
    }

        public function generateStaffICard($client, $staff_id)
{
    // Find the staff member by their staff_id
    $staff = Staff::where('id', $staff_id)->first();

    // Check if the staff member exists
    if (!$staff) {
        return redirect()->back()->with('error', 'Staff member not found');
    }
       $customBackgrounds = \App\Models\CustomBackground::all();

    // You can customize this logic to generate the I-Card as per your requirements
    // For demonstration, we'll assume you're just passing the staff data to a view

    return view('dashboard.staff.generateICard', compact('staff', 'client','customBackgrounds'));
}

    public function getStaffList(Request $request, $client)
    {
        changeDB($client);
        $staffs     = Staff::all();
        return response()->json([
            'staffs'     => $staffs
        ]);
    }

}
