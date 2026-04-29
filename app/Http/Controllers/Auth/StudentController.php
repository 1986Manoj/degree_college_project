<?php

namespace App\Http\Controllers\Auth;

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
use Carbon\Carbon;
use App\Models\SubmitFeesReceipt;
use App\Models\Stopage;
use App\Models\PaymentModeHistory;
use Illuminate\Support\Facades\DB;
use App\Models\Feessetup;
use App\Models\ClassSubjectAllotment;
use App\Models\Subject;
use Illuminate\Support\Facades\Response;
use App\Models\FeeDiscountRequest;
use App\Models\Course;
use App\Models\ClassSubject;
use Barryvdh\DomPDF\Facade\Pdf;


class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    //
    public function addNewStudent($client)
    {
        $schoolclasses = SchoolClass::all();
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
        $routes        = Stopage::uniqueRoutes();
        $courses       = Course::where('active_status', 'ACTIVE')->get();
        return view('dashboard.add_new_student', compact(
            [
                'client',
                'schoolclasses',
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
                'routes',
                'courses'
            ]
        ));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $client)
    {

        try {

            $validator = Validator::make($request->all(), [
                'pic'                        => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:100',
                'roll_no'                    => 'required|string|max:255',
                'admission_date'             => 'required|date',
                'first_name'                 => 'required|string|max:255',
                'last_name'                  => 'nullable|string|max:255',
                'middle_name'                => 'nullable|string|max:255',
                'gender'                     => 'required|string|in:M,F,O',
                'category'                   => 'required|string|in:GEN,SC,ST,EWS,OTH,OBC',
                'dob'                        => 'required|date',
                'religion'                   => 'required|string|in:HINDU,MUSLIM,CHRISTIAN,SIKHS,BODH,JAIN,OTH',
                'group'                      => 'required|string|max:255',
                'blood_group'                => 'nullable|string',
                'adhar_no'                   => 'required|string|max:255',
                'pen_no'                     => 'nullable|string|max:255',
                'address'                    => 'required|string|max:255',
                'district'                   => 'nullable|string|max:255',
                'state'                      => 'required|string|max:255',
                'email'                      => 'nullable|email|max:255',
                'guar_name'                  => 'required|string|max:255',
                'guar_contact'               => 'required|string|regex:/^[0-9]{10}$/',
                'guar_email'                 => 'nullable|email|max:255',
                'father_name'                => 'required|string|max:255',
                'father_contact'             => 'required|string|regex:/^[0-9]{10}$/',
                'father_email'               => 'nullable|email|max:255',
                'mother_name'                => 'required|string|max:255',
                'class'                      => 'required|string|max:255',
                'section'                    => 'required|string|max:255',
                'side'                       => 'required|string|max:255',
                'medium'                     => 'required|string|max:255',
                'transport'                  => 'required|string|max:255',
                'transport_pick_location'    => 'nullable|string|max:255',
                'route'                      => 'nullable|string|max:255',
                'nationality'                => 'required|string|max:255',
                'session'                    => 'required|string|max:255',
                'father_adhar_no'            => 'required|string|max:255',
                'u_dise_no'                  => 'nullable|string|max:255',
                'transport_start_date'       => 'nullable|date',
                'board'                      => 'required|string',


            ]);
            if ($validator->fails()) {
                //dd($validator);
                return redirect()->back()->withErrors($validator)->withInput($request->all());
            }

            $data = $validator->validated();
            // $data = $request->all();
            $rollno = generateUniqueID('student', $client);
            $picName = null;
            if ($request->hasFile('pic')) {
                $pic = $request->file('pic');
                $picName =    $rollno . '.' . $pic->getClientOriginalExtension();
                //$path = $pic->move(public_path('students'), $picName);
                $path = $pic->move('students', $picName);
                // Save the logo path in the data array
                $data['pic'] = $picName;
            } else {
                $data['pic'] = null;
            }

            $data['roll_no'] = $rollno;
            Student::create($data);

            $redirectTo = route('add_new_student', ['client' => getCurrentClientName($request->path())]);
            return redirect($redirectTo)->with('success', 'Student created successfully');
        } catch (\Exception $e) {
            // Handle any other exceptions
            return redirect()->back()->with('error', 'Error creating student: ' . $e->getMessage())->withInput($request->all());
        }
    }

    public function registerStudentRecord(Request $request, $client)
    {


        try {

            $data = $request->validate([
                'pic'                    => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'session'                => 'required|string|max:255',
                'admission_date'         => 'required|date',
                'course'                 => 'nullable',
                'class'                  => 'nullable',
                'subjects_group'         => 'nullable',
                'other_subjects_group'   => 'nullable',
                'student_full_name'      => 'required|string|max:255',
                'gender'                 => 'required|string|in:M,F,O',
                'dob'                    => 'required|date',
                'category'               => 'required|string|in:GEN,SC,ST,OBC,EWS,OTH',
                'religion'               => 'required|string|in:HINDU,MUSLIM,CHRISTIAN,SIKHS,BODH,JAIN,OTH',
                'caste'                  => 'nullable|string|max:255',
                'nationality'            => 'required|string|max:255',
                'blood_group'            => 'nullable|string|max:255',
                'marital_status'         => 'nullable|string|max:255',
                'adhar_no'               => 'nullable|string|max:255',
                'u_dise_no'              => 'nullable|string|max:255',
                'pen_no'                 => 'nullable|string|max:255',
                'sr_no'                  => 'nullable|string|max:255',
                'apaar_id'               => 'nullable|string|max:255',
                'father_name'            => 'nullable|string|max:255',
                'mother_name'            => 'nullable|string|max:255',
                'parents_income'         => 'nullable|string|max:255',
                'address'                => 'required|string',
                'district'               => 'required|string|max:255',
                'state'                  => 'required|string|max:255',
                'pin_code'               => 'nullable|string|max:255',
                'contact_no'             => 'nullable|string|max:15',
                'whatsapp_no'            => 'nullable|string|max:15',
                'local_guardian_name'    => 'nullable|string|max:255',
                'relation'               => 'nullable|string|max:255',
                'local_address'          => 'nullable|string',
                'local_guardian_contact' => 'nullable|string|max:15',
                'last_school_name'       => 'nullable|string|max:255',
                'leaved_time'            => 'nullable|date',
                'group'                  => 'nullable|string|max:255',
                'group_certificate'      => 'nullable|mimes:jpeg,png,jpg,gif,svg,pdf|max:5000',
                'student_education'      => 'nullable',
            ]);

            // Parse JSON strings to arrays if they come as strings from FormData
            $arrayFields = ['subjects_group', 'other_subjects_group', 'student_education'];
            foreach ($arrayFields as $field) {
                if (isset($data[$field]) && is_string($data[$field])) {
                    $decoded = json_decode($data[$field], true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $data[$field] = $decoded;
                    }
                }
            }

            $rollno = generateUniqueID('student', $client);
            $picName = null;
            $school  = getSchool($client);
            if ($request->hasFile('pic') && $school) {
                $schoolLogo = $request->file('pic');
                $picName = $school->slug . '/students/' .  $rollno  . '.' . $schoolLogo->getClientOriginalExtension(); // Construct new logo filename
                // Move the uploaded file to the appropriate directory
                $path = $schoolLogo->move('storage/' . $school->slug . '/students', $picName);
                // Save the logo path in the data array
                $data['pic'] = 'storage/' . $picName;
            } else {
                $data['pic'] = null;
            }

            if ($request->hasFile('group_certificate') && $school) {
                $certFile = $request->file('group_certificate');
                $certName = $school->slug . '/students/group_certificate_' .  $rollno  . '.' . $certFile->getClientOriginalExtension();
                $certFile->move('storage/' . $school->slug . '/students', $certName);
                $data['group_certificate'] = 'storage/' . $certName;
            } else {
                $data['group_certificate'] = null;
            }

            $data['roll_no'] = $rollno;
            // dd($data['class']);
            Student::create($data);

            return response()->json(['message' => 'Student created successfully'], 200);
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

    public function autocomplete(Request $request, $client)
    {
        try {
            changeDB($client);
            $term = $request->input('term');
            // Use $client in your logic if needed

            // Check if the term is blank or null, return an empty array
            if (empty($term)) {
                return response()->json([]);
            }
            $termParts = explode(' ', $term);

            $students = Student::leftJoin('school_classes', 'students.class', '=', 'school_classes.class_name')
                ->where(function ($query) use ($termParts) {
                    foreach ($termParts as $part) {
                        $query->where(function ($subQuery) use ($part) {
                            $subQuery->where('students.roll_no', 'like', '%' . $part . '%')
                                ->orWhere('students.student_full_name', 'like', '%' . $part . '%')
                                ->orWhere('school_classes.class_name', 'like', '%' . $part . '%');
                        });
                    }
                })
                ->select('students.roll_no', 'students.student_full_name', 'students.contact_no', 'school_classes.class_name as class')
                ->get();

            $formattedStudents = [];
            foreach ($students as $student) {
                $formattedStudents[] = [
                    'profile' => 'Student',
                    'id' => $student->roll_no,
                    'full_name' =>  $student->student_full_name,
                    'contact' => $student->contact_no,
                    'class' => $student->class,
                ];
            }


            return response()->json($formattedStudents);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }



    public function showStudentProfile(Request $request, $client, $id)
    {
        $student            = Student::where('roll_no', $id)->first();
        $selectedSession    = $student->session; // Hardcoded as per your requirement

        // Get optimized data from your new function
        $monthlyData        = $this->getFeesStructureForEachMonthOptimizeNew($student, $selectedSession);

        $feesDetail         = $monthlyData['data'];
        $masterPanelData    = $monthlyData['master_panel'];
        $monthlyFeesSummary = $monthlyData['monthly_summary'];

        // Basic Configurations
        $schoolclasses = SchoolClass::all();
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
        $subjects      = Subject::all();
        $routes        = Stopage::uniqueRoutes();

        // Database Switching Logic
        changeDBToBaseClient();
        $school = School::where('slug', '=', $client)->first();
        changeDB($client);

        /**
         * MAPPING DATA FROM THE OPTIMIZED FUNCTION
         * These variables now use the calculated totals from your loop
         */
        $getTotalFeesSetupTillMonth     = $masterPanelData['totalFeesSetupTillCurrMonth'];
        $getTotalFeesSetupForYear       = $masterPanelData['totalFeesForYear'];
        $getTotalDiscountForTillMonth   = getApprovedDiscountAmount($student->roll_no, $selectedSession, 'ALL', 'ALL', Carbon::now()->month);
        $getTotalDiscountForSession     = getApprovedDiscountAmount($student->roll_no, $selectedSession, 'ALL', 'ALL');
        $getTotalPaidFeesForSession     = $masterPanelData['TotalPaidFeesForYear'];

        // Header Calculations
        $totalFees                  = '₹' . ($getTotalPaidFeesForSession > 0 ? ($getTotalPaidFeesForSession + $getTotalDiscountForTillMonth) : 0) . '/₹' . $getTotalFeesSetupForYear;
        $totalPaid                  = '₹' . ($getTotalPaidFeesForSession > 0 ? ($getTotalPaidFeesForSession + $getTotalDiscountForTillMonth) : 0) . '/₹' . $getTotalFeesSetupTillMonth;

        // Total Balance = (Fees due until now) - (Paid + Discount)
        // This will correctly show 0 or negative (advance) if the session hasn't started
        $totalBalance      = $getTotalFeesSetupTillMonth - ($getTotalPaidFeesForSession + $getTotalDiscountForTillMonth);
        $totalDuesTillDate = $totalBalance + $student->previous_session_fees_balance;

        $submitFeesHeader = [
            'totalFees'         => $totalFees,
            'totalDiscount'     => getApprovedDiscountAmount($student->roll_no, $selectedSession, 'ALL', 'ALL', Carbon::now()->month), //$getTotalDiscountForSession,
            'totalPaid'         => $totalPaid,
            'totalBalance'      => $totalBalance,
            'totalDuesTillDate' => $totalDuesTillDate
        ];

        return view('dashboard.students.new_show', compact([
            'client',
            'student',
            'schoolclasses',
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
            'feesDetail',
            'routes',
            'school',
            'submitFeesHeader',
            'selectedSession',
            'monthlyFeesSummary',
            'subjects'
        ]));
    }

    public function show($client, $id)
    {

        $student            = Student::where('roll_no', $id)->first();
        $sessions      = config('constants.SESSIONS', []);
        $groups        = config('constants.GROUP', []);
        $states        = config('constants.STATES', []);
        $genders       = config('constants.GENDER', []);
        $religions     = config('constants.RELIGION', []);
        $bloodgroups   = config('constants.BLOOD_GROUP', []);
        $categories    = config('constants.CATEGORY', []);
        $courses       = Course::where('active_status', 'ACTIVE')->get();

        $feesSetup     = Feessetup::getSemesterFeeSetups($student);

        return view('dashboard.students.show', compact([
            'client',
            'student',
            'sessions',
            'groups',
            'states',
            'genders',
            'religions',
            'bloodgroups',
            'categories',
            'courses',
            'feesSetup'
        ]));
    }


    public function getFeesStructureForEachMonthOptimize($student, $session)
    {
        $data               = [];
        $academicMonths     = config('constants.ACADEMIC_MONTHS', []);
        $months             = array_column($academicMonths, 'value'); // Extract month values
        // Get the current month number
        $currentMonthNumber = Carbon::now()->month;
        $studentStatus      = getStudentFlag($student->admission_date, getCurrentSession());

        // Retrieve all fees setups and paid/discount amounts for the student for all months in one query
        $feesSetups = Feessetup::where('session', $session)
            ->whereIn('medium', ['ALL', $student->medium])
            ->whereIn('student_type', ['ALL', $studentStatus])
            ->whereIn('side', ['ALL', $student->side])
            ->where(function ($query) use ($student, $academicMonths) {
                $query->where(function ($q) use ($student, $academicMonths) {
                    foreach ($academicMonths as $month) {
                        $q->orWhereRaw("FIND_IN_SET(?, for_months)", [$month['value']]);
                    }
                })
                    ->where(function ($q) use ($student) {
                        $q->whereRaw("FIND_IN_SET(?, classes)", [$student->class]);
                    });
            })
            ->get();
        $monthlyFeesSummary     = [];
        $masterPanel            = [];
        // Check if $feesSetups is a Collection and use it
        if ($feesSetups instanceof \Illuminate\Support\Collection) {
            // Prepare a list of all fees types for batch processing
            $feesTypes = $feesSetups->flatMap(function ($setup) {
                return $setup->pluck('slug');
            })->unique();
            // Add 'TRANSPORT' to the fees types
            $feesTypes->push('TRANSPORT')->unique();
            // Pre-fetch paid and discount amounts for all fees types in all months
            $paidAmounts = SubmitFeesReceipt::whereIn('fees_type', $feesTypes)
                ->whereIn('for_month', $months)
                ->where('session', $session)
                ->where('roll_no', $student->roll_no)
                ->get();

            // Manually group and sum the paidAmounts
            $paidAmountsGrouped = $paidAmounts->groupBy(function ($item) {
                return "{$item->fees_type}_{$item->for_month}";
            })->map(function ($group) {
                return [
                    'total_paid_amount' => $group->sum('paid_amount'),
                    'total_discount_amount' => $group->sum('discount'),
                    'remark'                => $group[count($group) - 1]->remark
                ];
            });

            // Prepare the array structure for each month with fees type and paid amount
            $monthlyFeesData = [];

            // Filter out the paid amounts where 'paid_amount' is 0 in advance
            $filteredPaidAmounts = $paidAmounts->where('paid_amount', '<>', 0);

            // Group the filtered data by month
            $groupedPaidAmounts = $filteredPaidAmounts->groupBy('for_month');

            // Loop through each month and map the necessary data in one go
            foreach ($months as $month) {
                if ($groupedPaidAmounts->has($month)) {
                    $monthlyFeesData[$month] = $groupedPaidAmounts->get($month)
                        ->map(function ($item) {
                            return [
                                'fees_type' => $item->feesSetup ? $item->feesSetup->fees_name : $item->fees_type,
                                'paid_amount' => $item->paid_amount ?? null,
                                'actual_fees' => $item->actual_fees ?? null,
                                'due_amount'  => $item->due_amount ?? null,
                                'discount'    => $item->discount ?? null,
                                'dos'         => $item->date_of_submit ? Carbon::parse($item->date_of_submit)->format('d-m-Y') : null,
                            ];
                        })->toArray();
                } else {
                    // If no data exists for the month, you can initialize with an empty array or handle as needed
                    $monthlyFeesData[$month] = [];
                }
            }

            $stopage                      = getTransportFeesSetupForStudent($student, $session);
            $totalFeesForYear             = 0;
            $totalFeesTillCurrMonth       = 0;
            $currentMonthFlag             = true;
            $totalDiscountForYear         = 0;
            $totalPaidFeesForYear         = 0;
            $studentTransportActiveMonths = explode(',', $student->transport_active_months);
            // Process each month
            foreach ($academicMonths as $month) {

                $monthValue = $month['value'];
                $feesSetupArray = $feesSetups->filter(function ($setup) use ($monthValue) {
                    return in_array($monthValue, explode(',', $setup->for_months));
                })->map(function ($setup) {
                    return $setup->toArray(); // Convert each FeesSetup instance to an array
                });

                if ($student->transport === 'YES' && in_array($monthValue, $studentTransportActiveMonths)) {
                    $transportFeesSetup = $this->getTransportFeesSetup($session, $monthValue, $stopage); //getTransportFeesSetup($student, $monthValue , $stopage);
                    if ($transportFeesSetup) {
                        $feesSetupArray->push($transportFeesSetup); // Convert to array if it's an object
                    }
                }


                $totalActualFees = 0;
                $totalDiscount   = 0;
                $totalPaidFees   = 0;
                $totalPendingFees = 0;

                $feesSetupArray = $feesSetupArray->map(function ($feesSetup) use (
                    $student,
                    $session,
                    $monthValue,
                    $paidAmountsGrouped,
                    &$totalActualFees,
                    &$totalDiscount,
                    &$totalPaidFees,
                    &$totalPendingFees,
                    &$totalFeesForYear,
                    &$currentMonthFlag,
                    &$currentMonthNumber,
                    &$totalFeesTillCurrMonth,
                    &$totalDiscountForYear,
                    &$totalPaidFeesForYear
                ) {
                    $paidKey = "{$feesSetup['slug']}_{$monthValue}";
                    $amounts = $paidAmountsGrouped->get($paidKey, ['total_paid_amount' => 0, 'total_discount_amount' => 0, 'remark' => '']);
                    $actualFees = getFees($student, $feesSetup);
                    $pendingFees = $actualFees - ($amounts['total_paid_amount'] + $amounts['total_discount_amount']);

                    $feesSetup['actual_fees'] = $actualFees;
                    $feesSetup['submit_fees'] = $amounts['total_paid_amount'];
                    $feesSetup['discount'] = $amounts['total_discount_amount'];
                    $feesSetup['pending_fees'] = $pendingFees;
                    $feesSetup['fees_submit_status'] = getFeesStatus($actualFees, $pendingFees);
                    $feesSetup['remark']             = $amounts['remark'];
                    //For Monthly Summary
                    $totalActualFees                  = $totalActualFees + $actualFees;
                    $totalDiscount                    = $totalDiscount + $amounts['total_discount_amount'];
                    $totalPaidFees                    = $totalPaidFees + $amounts['total_paid_amount'];
                    $totalPendingFees                 = $totalPendingFees + $pendingFees;
                    $totalFeesForYear                 = $totalFeesForYear + $actualFees;
                    $totalDiscountForYear             = $totalDiscountForYear + $amounts['total_discount_amount'];
                    $totalPaidFeesForYear             = $totalPaidFeesForYear + $amounts['total_paid_amount'];
                    if (($currentMonthFlag && $currentMonthNumber != $monthValue)  || $currentMonthNumber == $monthValue) {
                        $totalFeesTillCurrMonth  = $totalFeesTillCurrMonth + $actualFees;
                        if ($currentMonthNumber == $monthValue) {
                            $currentMonthFlag        = false;
                        }
                    }

                    return $feesSetup;
                });

                $data[$monthValue] = [
                    "fees_setup" => $feesSetupArray
                ];

                //Get Fees Submit Status

                $feesSubmitStatus  = null;
                if ($totalPendingFees == $totalActualFees  && $totalPendingFees != 0) {
                    $feesSubmitStatus = 'PENDING';
                } else if ($totalPendingFees == 0) {
                    $feesSubmitStatus = 'PAID';
                } else {
                    $feesSubmitStatus = 'PARTIALLY';
                }
                //



                $monthlyFeesSummary[$month['label']] = [
                    'totalFees' => $totalActualFees, //$this->getTotalFees($student, $session, $monthValue),
                    'totalDiscountFees' =>  $totalDiscount, //$this->getTotalDiscountFees($session, $student, $monthValue),
                    'totalPaidFees' => $totalPaidFees, //$this->getTotalPaidFees($session, $student, $monthValue),
                    'totalDueFees' => $totalPendingFees, //$this->getTotalDueFees($student, $monthValue),
                    'feesSubmitStatus' =>  $feesSubmitStatus, //$this->getFeesSubmitStatus($student, $monthValue),
                    'monthlyFeesBreakdown' => $monthlyFeesData[$monthValue]
                ];
            }

            $masterPanel = [
                'totalFeesForYear'                => $totalFeesForYear,
                'totalFeesSetupTillCurrMonth'     => $totalFeesTillCurrMonth,
                'totalDiscountForYear'            => $totalDiscountForYear,
                'TotalPaidFeesForYear'            => $totalPaidFeesForYear
            ];
        }

        return [
            'data' => $data,
            'monthly_summary' => $monthlyFeesSummary,
            'master_panel'    => $masterPanel
        ];
    }

    public function getFeesStructureForEachMonthOptimizeNew($student, $session)
    {
        $data = [];
        $monthlyFeesSummary = [];
        $academicMonths = config('constants.ACADEMIC_MONTHS', []);
        $monthValues = array_column($academicMonths, 'value');

        $now = Carbon::now();
        $sessionYears = explode('-', $session);
        $startYear = (int)$sessionYears[0];
        $endYear = isset($sessionYears[1]) ? (int)$sessionYears[1] : ($startYear + 1);

        $activeTransportMonths = explode(',', $student->transport_active_months);
        // 1. Fetch Fees Setups
        $feesSetups = getStudentFeesSetups($student, $session);
        // 1.5 Fetch APPROVED Discount Requests for this student and session
        // We group them by fees_slug for faster lookup
        $approvedDiscounts = FeeDiscountRequest::where('roll_no', $student->roll_no)
            ->where('session', $session)
            ->where('admin_approved_status', 'APPROVED')
            ->get();


        // 2. Fetch Paid Re
        $receipts = SubmitFeesReceipt::where('roll_no', $student->roll_no)
            ->where('session', $session)
            ->get();

        // Grouping payments
        $paymentsGrouped = $receipts->groupBy(fn($i) => "{$i->fees_type}_{$i->for_month}")->map(fn($group) => [
            'total_paid' => $group->sum('paid_amount'),
            'total_discount' => $group->sum('discount'),
            'history' => $group->filter(fn($r) => $r->paid_amount > 0)->map(fn($r) => [
                'fees_type' => $r->feesSetup ? $r->feesSetup->fees_name : $r->fees_type,
                'paid_amount' => $r->paid_amount,
                'actual_fees' => $r->actual_fees,
                'due_amount' => $r->due_amount,
                'discount' => $r->discount,
                'dos' => $r->date_of_submit ? Carbon::parse($r->date_of_submit)->format('d-m-Y') : null,
            ])->values()->toArray()
        ]);

        $masterPanel = [
            'totalFeesForYear' => 0,
            'totalFeesSetupTillCurrMonth' => 0,
            'totalDiscountForYear' => 0,
            'TotalPaidFeesForYear' => 0
        ];

        $stopage = getTransportFeesSetupForStudent($student, $session);

        // 3. Main Academic Month Loop
        foreach ($academicMonths as $month) {
            $mVal = (int)$month['value'];
            $mLabel = $month['label'];

            $targetYear = ($mVal >= 4) ? $startYear : $endYear;
            $monthDate = Carbon::createFromDate($targetYear, $mVal, 1)->startOfMonth();
            $isFutureMonth = $monthDate->isAfter($now->startOfMonth());

            $monthSetups = $feesSetups->filter(fn($s) => in_array($mVal, explode(',', $s->for_months)))->map(fn($s) => $s->toArray())->values();

            if ($student->transport === 'YES' && in_array($mVal, $activeTransportMonths)) {
                $tSetup = $this->getTransportFeesSetup($session, $mVal, $stopage);
                if ($tSetup) $monthSetups->push($tSetup);
            }

            $mActual = 0;
            $mPaid = 0;
            $mDisc = 0;
            $mPending = 0;
            $mBreakdown = [];

            $processedSetups = $monthSetups->map(function ($setup) use ($mVal, $student, $paymentsGrouped, $approvedDiscounts, $isFutureMonth, &$mActual, &$mPaid, &$mDisc, &$mPending, &$mBreakdown, $feesSetups, $session) {
                $key = "{$setup['slug']}_{$mVal}";
                $pay = $paymentsGrouped->get($key, ['total_paid' => 0, 'total_discount' => 0, 'history' => []]);

                // Calculate Actual Fees
                $actual = $setup['general_fees']; //getFees($student, $setup);

                // --- NEW DISCOUNT LOGIC START ---
                // Check if there is an admin approved discount for this specific slug and this month
                $adminDiscountAmount = 0;

                $feesType = $setup['slug'] == 'TRANSPORT' ? 'TRANSPORT_FEES' : ($feesSetups->firstWhere('slug', $setup['slug'])->fees_type ?? 'N/A');

                $matchingDiscount = null;

                if ($setup['slug'] == 'TRANSPORT') {
                    $matchingDiscount =  $approvedDiscounts->where('fees_slug', 'TRANSPORT_FEES')->first();
                } else {
                    $matchingDiscount =  $approvedDiscounts->where('fees_slug', $feesType)->first();
                }


                if ($matchingDiscount && in_array($mVal, (array)$matchingDiscount->active_months)) {
                    $receipt = SubmitFeesReceipt::where('roll_no', $student->roll_no)
                        ->where('for_month', $mVal)
                        ->where('fees_category', $feesType)
                        ->where('session', $session)
                        ->first();

                    $adminDiscountAmount = ($receipt && $receipt->discount > 0) ? 0 : $matchingDiscount->discount_amount;
                }


                // --- NEW DISCOUNT LOGIC END ---

                // Total Discount = Payment Discount + Admin Approved Discount
                $totalEffectiveDiscount = $adminDiscountAmount;


                $pending = $actual - ($pay['total_paid'] + $pay['total_discount'] + $totalEffectiveDiscount);

                $mActual += $actual;
                $mPaid += $pay['total_paid'];
                $mPending += $pending;
                $mDisc += ($matchingDiscount) ? $totalEffectiveDiscount : 0;

                if (!empty($pay['history'])) {
                    $mBreakdown = array_merge($mBreakdown, $pay['history']);
                }

                $status = getFeesStatus($actual, $pending);
                if ($isFutureMonth && ($status === 'PENDING' || $status === 'UNPAID')) {
                    $status = 'UPCOMING';
                }

                return array_merge($setup, [
                    'actual_fees' => $pending,
                    'submit_fees' => $pay['total_paid'],
                    'discount' => $adminDiscountAmount, // Updated with Admin Discount
                    'pending_fees' => $pending,
                    'fees_submit_status' => $status,
                    'remark' => $pay['last_remark'] ?? ''
                ]);
            });

            $totalPaidAmtForMonth = SubmitFeesReceipt::sumOfPaidAmountForMonth($session, $mVal, $student->roll_no);


            // 4. Update Global Totals
            $masterPanel['totalFeesForYear'] += $mActual;
            $masterPanel['totalDiscountForYear'] += $mDisc;
            $masterPanel['TotalPaidFeesForYear'] += $totalPaidAmtForMonth;

            if (!$isFutureMonth) {
                $masterPanel['totalFeesSetupTillCurrMonth'] += $mActual;
            }

            //dd($processedSetups);
            $data[$mVal] = ["fees_setup" => $processedSetups];


            $monthlyFeesSummary[$mLabel] = [
                'totalFees' => $mActual,
                'totalDiscountFees' => getApprovedDiscountAmount($student->roll_no, $session, $month = $mVal, $feesSlug = "ALL"),
                'totalPaidFees' => $totalPaidAmtForMonth,
                'totalDueFees' => $mPending,
                'feesSubmitStatus' => ($isFutureMonth && $mPending > 0 && $mPaid == 0) ? 'UPCOMING' : $this->calculateStatus($mActual, $mPending),
                'monthlyFeesBreakdown' => $mBreakdown
            ];
        }


        return [
            'data' => $data,
            'monthly_summary' => $monthlyFeesSummary,
            'master_panel' => $masterPanel
        ];
    }

    /**
     * Internal Status Calculator
     */
    private function calculateStatus($actual, $pending)
    {
        if ($actual <= 0) return 'PAID';
        if ($pending >= $actual) return 'PENDING';
        if ($pending <= 0) return 'PAID';
        return 'PARTIALLY';
    }



    public function getTransportFeesSetup($session, $forMonth, $stopage)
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
            "tuition_fees_free" =>  $stopage->charges ?? 0,
            "session" => $session,
            "description" => "Transport",
            "active_status" => "YES",
            "allow_discount" => "YES",
            "deleted_at" => null,
            "actual_fees" => $stopage->charges ?? 0,
            "fees_submit_status" => "PENDING"
        ];
    }


    /**
     * Update a Student Record
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateStudentRecord(Request $request, $client)
    {

        try {

            $data = $request->validate([
                'roll_no'                => 'required|string|max:255',
                'session'                => 'required|string|max:255',
                'admission_date'         => 'required|date',
                'course'                 => 'nullable|string|max:255',
                'class'                  => 'nullable|string|max:255',
                'subjects_group'         => 'nullable',
                'other_subjects_group'   => 'nullable',
                'student_full_name'      => 'required|string|max:255',
                'gender'                 => 'required|string|in:M,F,O',
                'dob'                    => 'required|date',
                'category'               => 'required|string|in:GEN,SC,ST,EWS,OTH,OBC',
                'religion'               => 'required|string|in:HINDU,MUSLIM,CHRISTIAN,SIKHS,BODH,JAIN,OTH',
                'caste'                  => 'nullable|string|max:255',
                'nationality'            => 'required|string|max:255',
                'blood_group'            => 'nullable|string|max:255',
                'marital_status'         => 'nullable|string|max:255',
                'adhar_no'               => 'nullable|string|max:255',
                'u_dise_no'              => 'nullable|string|max:255',
                'pen_no'                 => 'nullable|string|max:255',
                'sr_no'                  => 'nullable|string|max:255',
                'apaar_id'               => 'nullable|string|max:255',
                'father_name'            => 'nullable|string|max:255',
                'mother_name'            => 'nullable|string|max:255',
                'parents_income'         => 'nullable|string|max:255',
                'address'                => 'required|string',
                'district'               => 'required|string|max:255',
                'state'                  => 'required|string|max:255',
                'pin_code'               => 'nullable|string|max:255',
                'contact_no'             => 'nullable|string|max:15',
                'whatsapp_no'            => 'nullable|string|max:15',
                'local_guardian_name'    => 'nullable|string|max:255',
                'relation'               => 'nullable|string|max:255',
                'local_address'          => 'nullable|string',
                'local_guardian_contact' => 'nullable|string|max:15',
                'last_school_name'       => 'nullable|string|max:255',
                'leaved_time'            => 'nullable|date',
                'group'                  => 'nullable|string|max:255',
                'group_certificate'      => 'nullable|mimes:jpeg,png,jpg,gif,svg,pdf|max:5000',
                'student_education'      => 'nullable',
            ]);

            // Parse JSON strings to arrays if they come as strings from FormData
            $arrayFields = ['subjects_group', 'other_subjects_group', 'student_education'];
            foreach ($arrayFields as $field) {
                if (isset($data[$field]) && is_string($data[$field])) {
                    $decoded = json_decode($data[$field], true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $data[$field] = $decoded;
                    }
                }
            }

            $school = getSchool($client);
            if ($request->hasFile('group_certificate') && $school) {
                $certFile = $request->file('group_certificate');
                $certName = $school->slug . '/students/group_certificate_' .  $data['roll_no']  . '.' . $certFile->getClientOriginalExtension();
                $certFile->move('storage/' . $school->slug . '/students', $certName);
                $data['group_certificate'] = 'storage/' . $certName;
            }

            // Search for a student with the given roll_no
            $student = Student::where('roll_no', $data['roll_no'])->first();

            if ($student) {
                $student->update($data);
            }


            return response()->json(['message' => 'Update Student successfully'], 200);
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

    public function updateStudentPic(Request $request, $client)
    {

        try {

            $validator = Validator::make($request->all(), [
                'pic'                        => 'required|mimes:jpeg,png,jpg,gif,svg|max:5000',
                'roll_no'                    => 'required|string|max:255',
            ]);
            if ($validator->fails()) {
                //  dd($validator->errors());
                return redirect()->back()->withErrors($validator)->withInput($request->all());
            }

            $data = $validator->validated();

            // Search for a student with the given roll_no
            $student = Student::where('roll_no', $data['roll_no'])->first();


            if ($student) {
                // If a student with the given roll_no exists, update the existing record
                $previousPic = $student->pic;
                $school  = getSchool($client);
                // Delete the previous picture file, if it exists
                // Delete the old logo file if it exists
                if ($previousPic && File::exists(public_path('storage/' . $previousPic))) {
                    File::delete(public_path('storage/' . $previousPic));
                }

                $rollno = $data['roll_no'];
                $picName = null;
                if ($request->hasFile('pic')) {
                    $schoolLogo = $request->file('pic');
                    $picName = $school->slug . '/students/' . $data['roll_no'] . '.' . $schoolLogo->getClientOriginalExtension(); // Construct new logo filename
                    // Move the uploaded file to the appropriate directory
                    $path = $schoolLogo->move('storage/' . $school->slug . '/students', $picName);
                    // Save the logo path in the data array
                    $data['pic'] = 'storage/' . $picName;
                }
                $student->update($data);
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
    public function studentMasterView($client)
    {



        $students = Student::all();
        $schoolclasses = SchoolClass::all();
        $categories      = config('constants.CATEGORY', []);
        $courses       = Course::where('active_status', 'ACTIVE')->get();

        return view('dashboard.students.student_master_view', compact(
            [
                'client',
                'students',
                'schoolclasses',
                'categories',
                'courses'
            ]
        ));
    }

    //Student Master View
    public function studentAlumni($client)
    {
        $classSequence = ['PLAY_GROUP', 'NURSERY', 'KG', 'LKG', 'UKG', 'ONE', 'TWO', 'THREE', 'FOUR', 'FIVE', 'SIX', 'SEVEN', 'EIGHT', 'NINE', 'TEN', 'ELEVEN', 'TWELVE'];

        $students = Student::all()->sortBy([
            function ($student) use ($classSequence) {
                // Find the position of the student's class in your custom array
                return array_search($student->class, $classSequence);
            },
            // After sorting by class index, sort by name
            ['student_full_name', 'asc']
        ]);

        return view('dashboard.students.alumni', compact(
            [
                'client',
                'students'
            ]
        ));
    }


    public function submitFees($client, Request $request)
    {
        $data = $request->all();
        $selectedMonths = array_values($data['selectedMonths']);
        $feesRecords = [];
        $total = 0;

        // Fetch student and receipt number once
        $student = Student::where('roll_no', $data['roll_no'])->first();
        if (!$student) {
            return redirect()->back()->with('error', 'Student not found.');
        }

        $recieptNo = getReceiptNo($client);

        // Prepare fees records
        foreach ($selectedMonths as $value) {
            $indexes = array_keys($data['for_month'], $value);

            foreach ($indexes as $feesindex) {
                if ($data['fees_submit_status'][$feesindex] === 'PAID') {
                    continue;
                }

                $feesAmount = intval($data['fees_amount'][$feesindex]);
                $discount = intval($data['discount'][$feesindex]);
                $payinNow = intval($data['paying_now'][$feesindex]);
                $dueAmount = intval($data['due_amount'][$feesindex]);

                if ($feesAmount === ($discount + $payinNow + $dueAmount) && $discount >= 0 && $payinNow >= 0 && $dueAmount >= 0) {
                    $feesSetup = Feessetup::where('slug', $data['fees_type'][$feesindex])->first();
                    $feesRecords[] = [
                        'receipt_no' => $recieptNo,
                        'for_month' => $value,
                        'roll_no' => $data['roll_no'],
                        'name' => getFullName($student->first_name, $student->middle_name, $student->last_name),
                        'fees_type' => $data['fees_type'][$feesindex],
                        'actual_fees' => $feesAmount,
                        'fees_submit_status' => $this->feesStatus($feesAmount, $discount, $payinNow, $dueAmount),
                        'paid_amount' => $payinNow,
                        'due_amount' => $dueAmount,
                        'total_pay_now' => $data['total'] ?? 0,
                        'date_of_submit' => $data['date_of_submit'] ??  now(),
                        'submitted_by' => auth()->user()->id,
                        'discount' => $discount,
                        'remark' => $data['remark'][$feesindex],
                        'session' => $data['session'] ?? getSelectedSession(),
                        'created_at' => now(),
                        'updated_at' => now(),
                        'fees_category' => $feesSetup ? $feesSetup->fees_type : ($data['fees_type'][$feesindex] == 'TRANSPORT' ? 'TRANSPORT_FEES' : 'OTHER_FEES')
                    ];
                    $total += $payinNow;
                } else {
                    $academicMonths = config('constants.ACADEMIC_MONTHS', []);
                    $searchResult = collect($academicMonths)->firstWhere('value', '4');
                    return redirect()->back()->with('error', 'Submit Fees Detail is invalid for ' . $searchResult['label'] . ' month please check.');
                }
            }
        }

        // Check total fees calculation once
        if ($data['total'] != $total) {
            return redirect()->back()->with('error', 'Total Fees Calculation is wrong please check.');
        }

        // Use transactions to ensure data integrity
        DB::transaction(function () use ($feesRecords, $recieptNo, $data, $student) {
            // Batch insert fees records
            SubmitFeesReceipt::insert($feesRecords);

            // Insert payment mode history
            PaymentModeHistory::create([
                'receipt_no' => $recieptNo,
                'payment_mode' => $data['payment_mode'],
                'cheque_number' => $data['cheque_number'],
                'cheque_issue_date' => $data['cheque_issue_date'],
                'upi_transaction_number' => $data['upi_transaction_number'],
                'upi_transaction_datetime' => $data['upi_transaction_datetime'],
                'amount' => $data['total'],
                'fine' => $data['fine'] ?? 0,
                'roll_no' => $data['roll_no'],
                'added_by' => auth()->user()->id,
                'submitted_by' => $data['submitted_by']
            ]);
        });

        // Retrieve and aggregate data
        $receiptDetails = SubmitFeesReceipt::select(
            DB::raw('SUM(paid_amount) as total_paid_amount'),
            DB::raw('SUM(due_amount) as total_due_amount'),
            DB::raw('SUM(discount) as total_discount')
        )->where('receipt_no', $recieptNo)->first();

        $submitFeesDetail = SubmitFeesReceipt::where('receipt_no', $recieptNo)->get();
        $paymentHistory = PaymentModeHistory::where('receipt_no', $recieptNo)->first();
        $dateOfSubmit = isset($data['date_of_submit']) ? Carbon::parse($data['date_of_submit'])->format('d/m/Y') : now()->format('d/m/Y');
        return redirect()->back()->with([
            'success' => 'Fees Submit Successfully.',
            'submitFeesDetail' => $submitFeesDetail,
            'totalPaidAmount' => $receiptDetails->total_paid_amount,
            'totalDueAmount' => $receiptDetails->total_due_amount,
            'totalDiscount' => $receiptDetails->total_discount,
            'receipt_no' => $recieptNo,
            'paymentHistory' => $paymentHistory,
            'date_of_submit' => $dateOfSubmit,
        ]);
    }

    public function submitFeesForNewStudent($client, Request $request)
    {

        $data = $request->all();
        $selectedMonths = array_values($data['selectedMonths']);
        $feesRecords = [];
        $total = 0;

        // Fetch student and receipt number once
        $student = Student::where('roll_no', $data['roll_no'])->first();
        if (!$student) {
            return redirect()->back()->with('error', 'Student not found.');
        }

        $recieptNo = getReceiptNo($client);

        // Prepare fees records
        foreach ($selectedMonths as $value) {
            $indexes = array_keys($data['for_month'], $value);

            foreach ($indexes as $feesindex) {
                if ($data['fees_submit_status'][$feesindex] === 'PAID') {
                    continue;
                }

                $feesAmount = intval($data['fees_amount'][$feesindex]);
                $discount = intval($data['discount'][$feesindex]);
                $payinNow = intval($data['paying_now'][$feesindex]);
                $dueAmount = intval($data['due_amount'][$feesindex]);

                $feesSetup = Feessetup::where('slug', $data['fees_type'][$feesindex])->first();
                $feesCategory = $feesSetup ? $feesSetup->fees_type : ($data['fees_type'][$feesindex] == 'TRANSPORT' ? 'TRANSPORT_FEES' : 'OTHER_FEES');

                $feesRecords[] = [
                    'receipt_no' => $recieptNo,
                    'for_month' => $value,
                    'roll_no' => $data['roll_no'],
                    'name' => getFullName($student->first_name, $student->middle_name, $student->last_name),
                    'fees_type' => $data['fees_type'][$feesindex],
                    'actual_fees' => $feesAmount,
                    'fees_submit_status' => $this->feesStatus($feesAmount, $discount, $payinNow, $dueAmount),
                    'paid_amount' => $payinNow,
                    'due_amount' => $dueAmount,
                    'total_pay_now' => $data['total'] ?? 0,
                    'date_of_submit' => $data['date_of_submit'] ??  now(),
                    'submitted_by' => auth()->user()->id,
                    'discount' => $discount,
                    'remark' => $data['remark'][$feesindex],
                    'session' => $data['session'] ?? $student->session, //getSelectedSession(),
                    'created_at' => now(),
                    'updated_at' => now(),
                    'fees_category' => $feesCategory
                ];
                $total += $payinNow;
            }
        }

        // Check total fees calculation once
        if ($data['total'] != $total) {
            return redirect()->back()->with('error', 'Total Fees Calculation is wrong please check.');
        }

        // Use transactions to ensure data integrity
        DB::transaction(function () use ($feesRecords, $recieptNo, $data, $student) {
            // Batch insert fees records
            SubmitFeesReceipt::insert($feesRecords);

            // Insert payment mode history
            PaymentModeHistory::create([
                'receipt_no' => $recieptNo,
                'payment_mode' => $data['payment_mode'],
                'cheque_number' => $data['cheque_number'],
                'cheque_issue_date' => $data['cheque_issue_date'],
                'upi_transaction_number' => $data['upi_transaction_number'],
                'upi_transaction_datetime' => $data['upi_transaction_datetime'],
                'amount' => $data['total'],
                'fine' => $data['fine'] ?? 0,
                'roll_no' => $data['roll_no'],
                'added_by' => auth()->user()->id,
                'submitted_by' => $data['submitted_by']
            ]);

            updateFeesStatusInStudentTable($student->roll_no, getSelectedSession());
        });

        // Retrieve and aggregate data
        $receiptDetails = SubmitFeesReceipt::select(
            DB::raw('SUM(paid_amount) as total_paid_amount'),
            DB::raw('SUM(due_amount) as total_due_amount'),
            DB::raw('SUM(discount) as total_discount')
        )->where('receipt_no', $recieptNo)->first();

        $submitFeesDetail = SubmitFeesReceipt::where('receipt_no', $recieptNo)->get();
        $paymentHistory = PaymentModeHistory::where('receipt_no', $recieptNo)->first();
        $dateOfSubmit = isset($data['date_of_submit']) ? Carbon::parse($data['date_of_submit'])->format('d/m/Y') : now()->format('d/m/Y');
        return redirect()->back()->with([
            'success' => 'Fees Submit Successfully.',
            'submitFeesDetail' => $submitFeesDetail,
            'totalPaidAmount' => $receiptDetails->total_paid_amount,
            'totalDueAmount' => $receiptDetails->total_due_amount,
            'totalDiscount' => $receiptDetails->total_discount,
            'receipt_no' => $recieptNo,
            'paymentHistory' => $paymentHistory,
            'date_of_submit' => $dateOfSubmit,
        ]);
    }

    public function feesStatus($feesAmount, $discount, $payinNow, $dueAmount)
    {
        if ($payinNow == 0) {
            return 'PENDING';
        } else if ($dueAmount) {
            return 'PARTIALLY';
        } else if ($dueAmount == 0) {
            return 'PAID';
        }
    }

    public function showStudentAttendance(Request $request, $client)
    {
        $schoolclasses = SchoolClass::all();

        return view('dashboard.students.show_student_attendance', compact([
            'client',
            'schoolclasses'
        ]));
    }

    private function getTotalFees($student, $selectedSession, $monthValue)
    {
        return getTotalFeesSetupsForStudentForMonth($student, $selectedSession, $monthValue, $student->group)
            + getTransportFeesForStudent($student, $monthValue);
    }

    private function getTotalDiscountFees($selectedSession, $student, $monthValue)
    {
        return getTotalDiscountFeesForMonth($selectedSession, $student, $monthValue);
    }

    private function getTotalPaidFees($selectedSession, $student, $monthValue)
    {
        return getTotalPaidFeesForMonth($selectedSession, $student, $monthValue);
    }

    private function getTotalDueFees($student, $monthValue)
    {
        return getTotalDueFeesForMonth($student, $monthValue);
    }

    private function getFeesSubmitStatus($student, $monthValue)
    {
        return getFeesSubmitStatusForMonth($student, $monthValue);
    }

    public function destroy($client, $id)
    {

        // Find the staff member by ID and delete the record
        $student = Student::findOrFail($id);
        $student->delete();
        // Retrieve the updated list of staff members

        $students = Student::all();
        // Redirect to the staff list view with success message and updated staff list
        return redirect()->route('student_alumni', ['client' => $client])
            ->with([
                'success' => 'Student deleted successfully.',
                'students' => $students
            ]);
    }

    public function generateICard($client, $class)
    {
        $query  = Student::where('class', '=', $class)
                         ->where('current_session', getCurrentSession());

        if (request()->has('course') && request('course') != '') {
            $query->where('course', request('course'));
        }

        $allClassStudents = $query->get();

        if (request()->has('student_id') && request('student_id') != '') {
            $query->where('id', request('student_id'));
        }

        $students = $query->get();
        $school    = getSchoolInfo($client);
        $classes   = SchoolClass::all();
        $courses   = Course::where('active_status', 'ACTIVE')->get();
        $customBackgrounds = \App\Models\CustomBackground::all();
        return view('dashboard.students.generateICard', compact(['client', 'students', 'allClassStudents', 'school', 'classes', 'courses','customBackgrounds']));
    }

    public function fetchStudentsForICard(Request $request, $client)
    {
        $class = $request->get('class');
        $course = $request->get('course');

        $query = Student::where('current_session', getCurrentSession());
        dd($query->get());
        if ($class) {
            $query->where('class', '=', $class);
        }

        if ($course) {
            $query->where('course', $course);
        }

        $students = $query->get();
        $school = getSchoolInfo($client);

        $html = view('dashboard.students.icard_list', compact('client', 'students', 'school'))->render();

        return response()->json(['html' => $html]);
    }

    public function studentClassWiseList(Request $request, $client)
    {

        $course  = $request->get('course');
        $class = $request->get('classSlug');
        $gender         = $request->get('gender');
        $category       = $request->get('category');
        $sortedStudents = $this->getStudentList($course, $class, $gender, $category);

        $allSubjects = Subject::pluck('subject_name', 'id')->toArray();

        $getSubjectNames = function ($jsonIds) use ($allSubjects) {
            if (empty($jsonIds)) return '';
            $ids = is_string($jsonIds) ? json_decode($jsonIds, true) : $jsonIds;
            if (!is_array($ids)) return $jsonIds; // fallback
            $names = [];
            foreach ($ids as $id) {
                if (isset($allSubjects[$id])) $names[] = $allSubjects[$id];
            }
            return implode(', ', $names);
        };

        // Format response data
        $formattedStudents = $sortedStudents->map(function ($student) use ($getSubjectNames) {
            return [
                'course_name'               => $student->schoolClass->course->course_short ?? '',
                'class_name'                => $student->schoolClass->class_name ? $student->schoolClass->class_name . '-' . $student->section : '', // Get class name from relationship
                'roll_no'                   => $student->roll_no,
                'name'                      => $student->student_full_name ?? getFullName($student->first_name, $student->middle_name, $student->last_name),
                'gender'                    => $student->gender,
                'dob'                       => $student->dob ? Carbon::parse($student->dob)->format('d/m/Y') : '',
                'category'                  => $student->category,
                'religion'                  => $student->religion,
                'caste'                     => $student->caste,
                'nationality'               => $student->nationality,
                'blood_group'               => $student->blood_group,
                'marital_status'            => $student->marital_status,
                'adhar_no'                  => $student->adhar_no,
                'u_dise_no'                 => $student->u_dise_no,
                'pen_no'                    => $student->pen_no,
                'sr_no'                     => $student->sr_no,
                'apaar_id'                  => $student->apaar_id,
                'father_name'               => $student->father_name,
                'mother_name'               => $student->mother_name,
                'parents_income'            => $student->parents_income,
                'address'                   => $student->address,
                'district'                  => $student->district,
                'state'                     => $student->state,
                'pin_code'                  => $student->pin_code,
                'contact_no'                => $student->contact_no ?? $student->father_contact,
                'whatsapp_no'               => $student->whatsapp_no,
                'local_guardian_name'       => $student->local_guardian_name,
                'relation'                  => $student->relation,
                'local_address'             => $student->local_address,
                'local_guardian_contact'    => $student->local_guardian_contact,
                'last_school_name'          => $student->last_school_name,
                'leaved_time'               => $student->leaved_time ? Carbon::parse($student->leaved_time)->format('d/m/Y') : '',
                'group'                     => $student->group,
                'subjects_group'            => $getSubjectNames($student->subjects_group),
                'other_subjects_group'      => $getSubjectNames($student->other_subjects_group),
            ];
        });

        // Returning JSON response for AJAX call
        return response()->json($formattedStudents);
    }


    public function exportStudents(Request $request, $client)
    {
        // Fetch search parameters from the request
        $course         = $request->input('course');
        $classSlug = $request->input('classSlug');
        $gender         = $request->get('gender');
        $category       = $request->get('category');
        $sortedStudents = $this->getStudentList($course, $classSlug, $gender, $category);

        $allSubjects = Subject::pluck('subject_name', 'id')->toArray();

        $getSubjectNames = function ($jsonIds) use ($allSubjects) {
            if (empty($jsonIds)) return '';
            $ids = is_string($jsonIds) ? json_decode($jsonIds, true) : $jsonIds;
            if (!is_array($ids)) return $jsonIds; // fallback
            $names = [];
            foreach ($ids as $id) {
                if (isset($allSubjects[$id])) $names[] = $allSubjects[$id];
            }
            return implode(', ', $names);
        };

        // Generate filename with the current date
        $fileName = generateSortForm(getSchoolName($client)) . '-Students-' . Carbon::now()->format('dmY') . '.csv';

        // Define CSV headers
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        // Define the columns for the CSV
        $columns = [
            'Class',
            'Roll No',
            'Name',
            'Gender',
            'DOB',
            'Category',
            'Religion',
            'Caste',
            'Nationality',
            'Blood Group',
            'Marital Status',
            'Aadhar No',
            'U-Dise No',
            'Pen No',
            'SR No',
            'Apaar Id',
            'Father Name',
            'Mother Name',
            'Income',
            'Address',
            'District',
            'State',
            'Pin Code',
            'Contact No',
            'Whatsapp No',
            'Local Guardian Name',
            'Relation',
            'Local Address',
            'Local Contact No',
            'Last School/College',
            'Leaved Time',
            'Group',
            'Major Subjects',
            'Other Subjects',
        ];

        // Open a callback to write the CSV file
        $callback = function () use ($sortedStudents, $columns, $getSubjectNames) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            // Write each student to the CSV
            foreach ($sortedStudents as $student) {
                fputcsv($file, [
                    $student->schoolClass->class_name ? $student->schoolClass->class_name . '-' . $student->section : '',
                    $student->roll_no,
                    $student->student_full_name ?? getFullName($student->first_name, $student->middle_name, $student->last_name),
                    $student->gender === 'M' ? 'Male' : ($student->gender === 'F' ? 'Female' : 'Other'),
                    $student->dob ? Carbon::parse($student->dob)->format('d/m/Y') : '',
                    $student->category,
                    $student->religion,
                    $student->caste,
                    $student->nationality,
                    $student->blood_group,
                    $student->marital_status,
                    $student->adhar_no,
                    $student->u_dise_no,
                    $student->pen_no,
                    $student->sr_no,
                    $student->apaar_id,
                    $student->father_name,
                    $student->mother_name,
                    $student->parents_income,
                    $student->address,
                    $student->district,
                    $student->state,
                    $student->pin_code,
                    $student->contact_no ?? $student->father_contact,
                    $student->whatsapp_no,
                    $student->local_guardian_name,
                    $student->relation,
                    $student->local_address,
                    $student->local_guardian_contact,
                    $student->last_school_name,
                    $student->leaved_time ? Carbon::parse($student->leaved_time)->format('d/m/Y') : '',
                    $student->group,
                    $getSubjectNames($student->subjects_group),
                    $getSubjectNames($student->other_subjects_group)
                ]);
            }

            fclose($file);
        };

        // Return the streamed response
        return Response::stream($callback, 200, $headers);
    }

    public function exportStudentsPDF(Request $request, $client)
    {
        $course         = $request->input('course');
        $classSlug      = $request->input('classSlug');
        $gender         = $request->input('gender');
        $category       = $request->input('category');
        $selectedColumns = $request->input('columns', []);

        if (empty($selectedColumns)) {
            return back()->with('error', 'Please select at least one column to export.');
        }

        $sortedStudents = $this->getStudentList($course, $classSlug, $gender, $category);

        $allSubjects = Subject::pluck('subject_name', 'id')->toArray();

        $getSubjectNames = function ($jsonIds) use ($allSubjects) {
            if (empty($jsonIds)) return '';
            $ids = is_string($jsonIds) ? json_decode($jsonIds, true) : $jsonIds;
            if (!is_array($ids)) return $jsonIds; // fallback
            $names = [];
            foreach ($ids as $id) {
                if (isset($allSubjects[$id])) $names[] = $allSubjects[$id];
            }
            return implode(', ', $names);
        };

        // Format data
        $formattedStudents = $sortedStudents->map(function ($student) use ($getSubjectNames) {
            return [
                'course_name'               => $student->schoolClass->course->course_name ?? '',
                'class_name'                => $student->schoolClass->class_name ? $student->schoolClass->class_name . '-' . $student->section : '',
                'roll_no'                   => $student->roll_no,
                'name'                      => $student->student_full_name ?? getFullName($student->first_name, $student->middle_name, $student->last_name),
                'gender'                    => $student->gender === 'M' ? 'Male' : ($student->gender === 'F' ? 'Female' : 'Other'),
                'dob'                       => $student->dob ? Carbon::parse($student->dob)->format('d/m/Y') : '',
                'category'                  => $student->category,
                'religion'                  => $student->religion,
                'caste'                     => $student->caste,
                'nationality'               => $student->nationality,
                'blood_group'               => $student->blood_group,
                'marital_status'            => $student->marital_status,
                'adhar_no'                  => $student->adhar_no,
                'u_dise_no'                 => $student->u_dise_no,
                'pen_no'                    => $student->pen_no,
                'sr_no'                     => $student->sr_no,
                'apaar_id'                  => $student->apaar_id,
                'father_name'               => $student->father_name,
                'mother_name'               => $student->mother_name,
                'parents_income'            => $student->parents_income,
                'address'                   => $student->address,
                'district'                  => $student->district,
                'state'                     => $student->state,
                'pin_code'                  => $student->pin_code,
                'contact_no'                => $student->contact_no ?? $student->father_contact,
                'whatsapp_no'               => $student->whatsapp_no,
                'local_guardian_name'       => $student->local_guardian_name,
                'relation'                  => $student->relation,
                'local_address'             => $student->local_address,
                'local_guardian_contact'    => $student->local_guardian_contact,
                'last_school_name'          => $student->last_school_name,
                'leaved_time'               => $student->leaved_time ? Carbon::parse($student->leaved_time)->format('d/m/Y') : '',
                'group'                     => $student->group,
                'subjects_group'            => $getSubjectNames($student->subjects_group),
                'other_subjects_group'      => $getSubjectNames($student->other_subjects_group),
            ];
        });

        $pdf = \Mccarlosen\LaravelMpdf\Facades\LaravelMpdf::loadView('dashboard.students.student_pdf_report', [
            'students' => $formattedStudents,
            'selectedColumns' => $selectedColumns,
            'client' => $client
        ], [], [
            'format'           => 'A4-L',
            'autoScriptToLang' => true,
            'autoLangToFont'   => true,
            'mode'             => 'utf-8',
        ]);

        $fileName = generateSortForm(getSchoolName($client)) . '-Students-' . Carbon::now()->format('dmY') . '.pdf';

        return $pdf->stream($fileName);
    }

    public function getStudentList($course = 'ALL', $classSlug, $gender = 'ALL', $category = 'ALL')
    {

        $classSlugArray = getClassSequence(); // This array defines the desired order for class slugs

        // Default query fetching all students
        $query = Student::query();

        if ($course && $course !== 'ALL') {

            $classSlugs = SchoolClass::where('course_id', $course)->pluck('id')->toArray();

            if ($classSlug && $classSlug !== 'ALL') {
                $query->where('class', $classSlug);
            } else {
                $query->whereIn('class', $classSlugs);
            }
        } else {
            if ($classSlug && $classSlug !== 'ALL') {
                $query->where('class', $classSlug);
            }
        }

        if ($gender && $gender !== 'ALL') {
            $query->where('gender', $gender);
        }

        if ($category && $category !== 'ALL') {
            $query->where('category', $category);
        }



        // Select only the necessary columns along with date_of_birth
        $students = $query->with('schoolClass')->get();

        // Sorting students by class (using classSlugArray order), then by section, and finally by name
        $sortedStudents = $students->sort(function ($a, $b) use ($classSlugArray) {
            // Compare class order based on the custom array order
            $classComparison = array_search($a->class, $classSlugArray) <=> array_search($b->class, $classSlugArray);

            // If classes are the same, compare by section
            if ($classComparison === 0) {
                $sectionComparison = strcmp($a->section, $b->section);

                // If sections are also the same, compare by full name
                if ($sectionComparison === 0) {
                    $nameA = $a->first_name . ' ' . $a->middle_name . ' ' . $a->last_name;
                    $nameB = $b->first_name . ' ' . $b->middle_name . ' ' . $b->last_name;
                    return strcmp($nameA, $nameB);
                }

                return $sectionComparison;
            }

            return $classComparison;
        })->values(); // Reset keys to get a clean, ordered array

        return  $sortedStudents;
    }

    public function getClassesByCourse(Request $request, $client)
    {
        // DB switch karna
        changeDB($client);

        // Request parameter se course_id nikalna
        // URL example: /get-classes/{client}?course_id=5
        $course_id = $request->input('course_id');

        // Validation (optional but recommended)
        if (!$course_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'course_id parameter is required'
            ], 400);
        }

        $classes = SchoolClass::where('course_id', $course_id)
            ->where('active_status', 'ACTIVE')
            ->get();

        return response()->json([
            'status' => 'success',
            'count'  => $classes->count(),
            'data'   => $classes
        ]);
    }

    public function getSubjectsByClass(Request $request, $client)
    {
        // DB switch karna
        changeDB($client);

        // Request parameter se class_id nikalna
        // URL example: /get-subjects/{client}?class_id=10
        $class_id = $request->input('class_id');
        $subject_type = $request->input('subject_type');

        // Validation: Agar class_id nahi bheja gaya
        if (!$class_id) {
            return response()->json([
                'success' => false,
                'message' => 'class_id parameter is required.'
            ], 400);
        }

        // Subjects load karein with 'subject' relation
        $query = ClassSubject::with(['subject' => function ($q) {
            $q->select('id', 'subject_name', 'subject_code', 'subject_type');
        }])
            ->where('class_id', $class_id)
            ->where('is_active', 1);

        if (!empty($subject_type)) {
            $query->whereHas('subject', function ($q) use ($subject_type) {
                $q->where('subject_type', $subject_type);
            });
        }

        $data = $query->get();

        // Data check
        if ($data->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No subjects found for this class.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'success'  => true,
            'class_id' => $class_id,
            'data'     => $data
        ], 200);
    }

    public function getMinorSubjects(Request $request, $client)
    {
        // DB switch karna
        changeDB($client);

        $data = Subject::where(function ($q) {
            $q->where('subject_type', '!=', 'Major')
                ->orWhereNull('subject_type');
        })
            ->where('active_status', 'ACTIVE')
            ->select('id', 'subject_name', 'subject_code', 'subject_type')
            ->get();

        if ($data->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No minor subjects found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'success'  => true,
            'data'     => $data
        ], 200);
    }
}
