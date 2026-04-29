<?php

namespace App\Http\Controllers\Exam;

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
use App\Models\Student20242025;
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
use App\Models\Subject;
use App\Models\ReportCardSetting;
use App\Models\ResultMark;
use ConsoleTVs\Charts\Facades\Charts;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use App\Models\Exam;
use App\Models\ExamMark;
use App\Models\ExamSubjectSetting;
use Illuminate\Support\Facades\Auth;
use App\Models\StudentMarksheet;
use App\Models\ExamType;

class ExamController extends Controller
{
    public function __construct()
    {

        $this->middleware('guest')->except('logout');
    }

    public function printResult($client,$class)
    {

        if($class)
        {

        $rollNos = ResultMark::where('class', $class)
                                ->distinct()
                                ->pluck('roll_no')
                                ->toArray();



        $results = [];


        foreach($rollNos as $rollno)
        {

            $student      = Student::where('roll_no','=',$rollno)->first();

            if(!$student)
            {
               continue;
            }
            $subjectMarks = getClassWiseResult($class,$student->side,$rollno);
            $classd = SchoolClass::where('class_slug','=',$class);
            //dd(getChartForStudent($subjectMarks));
            $results[] =[
                        'class'   => SchoolClass::where('class_slug','=',$class)->first(),
                        'student' => $student,
                        'result'  => $subjectMarks,
                        'chart'   => getChartForStudent2023_2024($subjectMarks)
            ];

        }

        $school   = getSchoolInfo($client);
    }
    else
    {
        $results = [];
        $school  = null;
    }
         // Example data for marks in three subjects (Hindi, English, Math) for two terms
         $classes = SchoolClass::all();
        return view('dashboard.exam.print_result',compact(['client','results','school','classes']));
    }


// public function printNewResult(Request $request, $client, $class)
// {
//     // Switch database context
//     changeDB($client);

//     // 1. Fetch Basic Dropdown/Info
//     $exams    = Exam::all();
//     $classes  = SchoolClass::all();
//     $school   = getSchoolInfo($client);
//     $session  = getCurrentSession();
//     $sections = config('constants.SECTIONS', []);
//     $mediums  = config('constants.MEDIUM', []);
//     $sides    = config('constants.SIDE', []);
//     $streams  = config('constants.STREAM', []);

//     // 2. Extract Filters
//     $class    = $request->class;
//     $section  = $request->section;
//     $medium   = $request->medium;
//     $stream   = $request->stream;
//     $side     = $request->side;

//     // UPDATED: Received as an array from the multi-select
//     $exam_ids = $request->exam_id; // e.g., [1, 2, 5]

//     // Fetch all selected exam objects for the view
//         $selectedExams = Exam::whereIn('id', is_array($exam_ids) ? $exam_ids : [$exam_ids])->get();
//         $examCount = $selectedExams->count(); // This allows us to check the count in Blade
//         $sumOfExamMax = $selectedExams->sum('total_marks');

//     /* ----------------------------------------------------
//      * FETCH STUDENTS + MARKS (Updated for multiple exams)
//      * ---------------------------------------------------- */
//     $students = Student::query()
//         ->when($class, fn($q) => $q->where('class', $class))
//         ->when($section, fn($q) => $q->where('section', $section))
//         ->when($medium && strtolower($medium) !== 'all', fn($q) => $q->where('medium', $medium))
//         ->when($stream && strtolower($stream) !== 'all', fn($q) => $q->where('stream', $stream))
//         ->when($side && strtolower($side) !== 'all', fn($q) => $q->where('side', $side))
//         ->orderByRaw('CAST(class_roll_no AS UNSIGNED) ASC')
//         ->with(['examMarks' => function ($q) use ($exam_ids, $session) {
//             // UPDATED: Using whereIn to fetch marks for all selected exams
//             $q->whereIn('exam_id', is_array($exam_ids) ? $exam_ids : [$exam_ids])
//               ->where('session', $session)
//               ->orderBy('subject_slug');
//         }])
//         ->get();

//     /* ----------------------------------------------------
//      * CLASS SUBJECTS
//      * ---------------------------------------------------- */
//     $groupedSubjects = [];
//     if ($class != 'NONE') {
//         $groupedSubjects = getAllocatedSubjectsGrouped($class, $medium, $stream, $side);
//     }

//     // dd( $groupedSubjects);

//     /* ----------------------------------------------------
//      * PREPARE DATA & RANK CALCULATION
//      * ---------------------------------------------------- */
//     $rankData = [];

// foreach ($students as $stu) {

//     // Map marks by [exam_id][subject_slug]
//     $stu->marks_map = $stu->examMarks->groupBy('exam_id')->map(function ($items) {
//         return $items->keyBy('subject_slug');
//     });


//     $totalObt = $stu->examMarks->sum(fn($m) => $m->theory_obtain_marks);
//     $totalMax = $stu->examMarks->sum(fn($m) => $m->theory_max_marks);

//     $stu->final_total_obt = $totalObt;
//     $stu->final_total_max = $totalMax;

//     $rankData[] = [
//         'roll' => $stu->roll_no,
//         'percentage' => $totalMax > 0 ? ($totalObt / $totalMax) * 100 : 0
//     ];
// }

//     // Sort for ranking
//     usort($rankData, fn($a, $b) => $b['percentage'] <=> $a['percentage']);

//     $ranks = [];
//     $rankCounter = 1;
//     foreach ($rankData as $item) {
//         $ranks[$item['roll']] = $rankCounter++;
//     }

//     /* ----------------------------------------------------
//      * BAR CHART DATA
//      * ---------------------------------------------------- */
//     $charts = [];
//     foreach ($students as $stu) {
//         $subjectNames = [];
//         $percentages  = [];

//         foreach ($groupedSubjects as $group) {
//             $subObt = 0;
//             $subMax = 0;

//             foreach ($group['subjects'] as $sub) {
//                 $mark = $stu->marks_map[$sub['subject_slug']] ?? null;
//                 if ($mark) {
//                     $subMax += ($mark->theory_max_marks + $mark->practical_max_marks);
//                     $subObt += ($mark->theory_obtain_marks + $mark->practical_obtain_marks);
//                 }
//             }

//             $subjectNames[] = strtoupper($group['group_name']);
//             $percentages[]  = $subMax > 0 ? round(($subObt / $subMax) * 100, 2) : 0;
//         }

//         $charts[$stu->roll_no] = [
//             'labels' => $subjectNames,
//             'values' => $percentages,
//         ];
//     }

//     $views = [
//         'blooming_rose_academy' => 'dashboard.exam.result.exam_result',//'dashboard.exam.result.exam_result_blooming',
//         'rsv_public_school'     => 'dashboard.exam.result.exam_result',//'dashboard.exam.result.exam_result_rsv',
//         'sandbox_inter_collage' => 'dashboard.exam.result.exam_result',
//         'sister_neetu_international_intermediate_college'=>'dashboard.exam.result.exam_result'
//     ];



//     $bladepage = ($class !== 'NONE' && isset($views[$client]))
//                  ? $views[$client]
//                  : 'dashboard.exam.result.print_result';

//     $schoolName =   in_array($class, ["PLAY_GROUP","LKG","UKG","ONE","TWO","THREE","FOUR","FIVE"]) ?   $school->primary_school_name   :      $school->school_name;


//     return view($bladepage, compact(
//         'client', 'classes', 'class', 'sections', 'mediums', 'sides', 'streams',
//         'school', 'students', 'selectedExams', 'groupedSubjects',
//         'charts', 'ranks','examCount','sumOfExamMax','schoolName'
//     ));
// }

public function printNewResult(Request $request, $client, $class)
{
    changeDB($client);

    // Basic Data
    $exams    = Exam::all();
    $classes  = SchoolClass::all();
    $school   = getSchoolInfo($client);
    $session  = getCurrentSession();

    $sections = config('constants.SECTIONS', []);
    $mediums  = config('constants.MEDIUM', []);
    $sides    = config('constants.SIDE', []);
    $streams  = config('constants.STREAM', []);

    // Filters
    $class    = $request->class;
    $section  = $request->section;
    $medium   = $request->medium;
    $stream   = $request->stream;
    $side     = $request->side;
    $exam_ids = $request->exam_id;

    // Exam Order
    $order = ['UNIT_TEST_EXAM','MID_TERM_EXAM','UNIT_TEST2_EXAM','FINAL_EXAM'];

    // Static Marks Config
    $classExamMarks = [
        'NURSERY' => ['UNIT_TEST_EXAM'=>0,'MID_TERM_EXAM'=>250,'UNIT_TEST2_EXAM'=>0,'FINAL_EXAM'=>250],
        'LKG'     => ['UNIT_TEST_EXAM'=>0,'MID_TERM_EXAM'=>250,'UNIT_TEST2_EXAM'=>0,'FINAL_EXAM'=>250],
        'UKG'     => ['UNIT_TEST_EXAM'=>80,'MID_TERM_EXAM'=>300,'UNIT_TEST2_EXAM'=>80,'FINAL_EXAM'=>300],
        'ONE'     => ['UNIT_TEST_EXAM'=>180,'MID_TERM_EXAM'=>500,'UNIT_TEST2_EXAM'=>180,'FINAL_EXAM'=>500],
        'TWO'     => ['UNIT_TEST_EXAM'=>200,'MID_TERM_EXAM'=>550,'UNIT_TEST2_EXAM'=>200,'FINAL_EXAM'=>550],
        'THREE'   => ['UNIT_TEST_EXAM'=>200,'MID_TERM_EXAM'=>550,'UNIT_TEST2_EXAM'=>200,'FINAL_EXAM'=>550],
        'FOUR'    => ['UNIT_TEST_EXAM'=>220,'MID_TERM_EXAM'=>600,'UNIT_TEST2_EXAM'=>220,'FINAL_EXAM'=>600],
        'FIVE'    => ['UNIT_TEST_EXAM'=>220,'MID_TERM_EXAM'=>600,'UNIT_TEST2_EXAM'=>220,'FINAL_EXAM'=>600],
        'SIX'     => ['UNIT_TEST_EXAM'=>220,'MID_TERM_EXAM'=>700,'UNIT_TEST2_EXAM'=>220,'FINAL_EXAM'=>700],
        'SEVEN'   => ['UNIT_TEST_EXAM'=>220,'MID_TERM_EXAM'=>700,'UNIT_TEST2_EXAM'=>220,'FINAL_EXAM'=>700],
        'EIGHT'   => ['UNIT_TEST_EXAM'=>220,'MID_TERM_EXAM'=>700,'UNIT_TEST2_EXAM'=>220,'FINAL_EXAM'=>700],
    ];

    // Fetch Exams
    $selectedExams = Exam::whereIn('id', (array) $exam_ids)
        ->orderByRaw("FIELD(exam_type, '".implode("','", $order)."')")
        ->get();

    // ✅ Overwrite total_marks (IMPORTANT)
    $selectedExams = $selectedExams->map(function ($exam) use ($classExamMarks, $class) {

        $exam = clone $exam;

        $examType = strtoupper(trim($exam->exam_type));
        $currentClass = strtoupper(trim($class));

        $exam->total_marks = $classExamMarks[$currentClass][$examType] ?? 0;

        return $exam;
    });

    $examCount = $selectedExams->count();
    $sumOfExamMax = $selectedExams->sum('total_marks');

    // Students + Marks
    $students = Student::query()
        ->where('session', $session)
        ->when($class, fn($q) => $q->where('class', $class))
        ->when($section, fn($q) => $q->where('section', $section))
        ->when($medium && strtolower($medium) !== 'all', fn($q) => $q->where('medium', $medium))
        ->when($stream && strtolower($stream) !== 'all', fn($q) => $q->where('stream', $stream))
        ->when($side && strtolower($side) !== 'all', fn($q) => $q->where('side', $side))
        ->orderByRaw('CAST(class_roll_no AS UNSIGNED) ASC')
        ->with(['examMarks' => function ($q) use ($exam_ids, $session) {
            $q->whereIn('exam_id', (array)$exam_ids)
              ->where('session', $session)
              ->orderBy('subject_slug');
        }])
        ->get();

    // Subjects
    $groupedSubjects = [];
    if ($class != 'NONE') {
        $groupedSubjects = getAllocatedSubjectsGrouped($class, $medium, $stream, $side);
    }

    // Ranking
    $rankData = [];

    foreach ($students as $stu) {

        $stu->marks_map = $stu->examMarks->groupBy('exam_id')->map(function ($items) use ($groupedSubjects) {

            $mapped = [];
            foreach ($items as $item) {
                $mapped[strtoupper($item->subject_slug)] = $item;
            }

            foreach ($groupedSubjects as $group) {
                foreach ($group['subjects'] as $sub) {

                    $slug = strtoupper($sub['subject_slug']);

                    if (str_ends_with($slug, '_PRACTICAL') && !isset($mapped[$slug])) {

                        $main = str_replace('_PRACTICAL', '', $slug);

                        if (isset($mapped[$main])) {

                            $mainObj = $mapped[$main];

                            $mapped[$slug] = (object)[
                                'theory_obtain_marks' => 0,
                                'theory_max_marks' => 0,
                                'practical_obtain_marks' => $mainObj->practical_obtain_marks,
                                'practical_max_marks' => $mainObj->practical_max_marks,
                                'subject_slug' => $sub['subject_slug']
                            ];

                            $mainObj->practical_obtain_marks = 0;
                            $mainObj->practical_max_marks = 0;
                        }
                    }
                }
            }

            return $mapped;
        });

        $stu->stu_subjects = $groupedSubjects;

        $totalObt = $stu->examMarks->sum(fn($m) => $m->theory_obtain_marks + $m->practical_obtain_marks);
        $totalMax = $stu->examMarks->sum(fn($m) => $m->theory_max_marks + $m->practical_max_marks);

        $stu->final_total_obt = $totalObt;
        $stu->final_total_max = $totalMax;

        $rankData[] = [
            'roll' => $stu->roll_no,
            'percentage' => $totalMax > 0 ? ($totalObt / $totalMax) * 100 : 0
        ];
    }

    usort($rankData, fn($a, $b) => $b['percentage'] <=> $a['percentage']);

    $ranks = [];
    $rank = 1;
    foreach ($rankData as $r) {
        $ranks[$r['roll']] = $rank++;
    }

    // Charts
    $charts = [];
    foreach ($students as $stu) {

        $labels = [];
        $values = [];

        foreach ($stu->stu_subjects as $group) {

            $subObt = 0;
            $subMax = 0;

            foreach ($group['subjects'] as $sub) {
                foreach ($selectedExams as $exam) {

                    $mark = $stu->marks_map[$exam->id][strtoupper($sub['subject_slug'])] ?? null;

                    if ($mark) {
                        $subMax += ($mark->theory_max_marks + $mark->practical_max_marks);
                        $subObt += ($mark->theory_obtain_marks + $mark->practical_obtain_marks);
                    }
                }
            }

            $labels[] = strtoupper($group['group_name']);
            $values[] = $subMax > 0 ? round(($subObt / $subMax) * 100, 2) : 0;
        }

        $charts[$stu->roll_no] = [
            'labels' => $labels,
            'values' => $values,
        ];
    }

    // Check if topper list is requested
    if ($request->input('view_type') === 'topper_list') {
        $students->each(function ($student) use ($ranks) {
            $student->rank = $ranks[$student->roll_no] ?? 'N/A';
        });

        $sortedStudents = $students->sortBy('rank');
 // ✅ FIXED schoolName
    $schoolName = in_array($class, ["PLAY_GROUP","LKG","UKG","ONE","TWO","THREE","FOUR","FIVE"])
        ? $school->primary_school_name
        : $school->school_name;
        return view('dashboard.exam.result.topper_list', compact(
            'client', 'classes', 'class', 'sections', 'mediums', 'sides', 'streams',
            'school', 'sortedStudents', 'selectedExams', 'groupedSubjects',
            'examCount', 'sumOfExamMax', 'schoolName'
        ));
    }


    // View select
    $views = [
        'blooming_rose_academy' => 'dashboard.exam.result.exam_result',
        'rsv_public_school'     => 'dashboard.exam.result.exam_result',
        'sandbox_inter_collage' => 'dashboard.exam.result.exam_result',
        'sister_neetu_international_intermediate_college'=>'dashboard.exam.result.exam_result'
    ];

    $bladepage = ($class !== 'NONE' && isset($views[$client]))
        ? $views[$client]
        : 'dashboard.exam.result.print_result';

    // ✅ FIXED schoolName
    $schoolName = in_array($class, ["PLAY_GROUP","LKG","UKG","ONE","TWO","THREE","FOUR","FIVE"])
        ? $school->primary_school_name
        : $school->school_name;

    return view($bladepage, compact(
        'client', 'classes', 'class', 'sections', 'mediums', 'sides', 'streams',
        'school', 'students', 'selectedExams', 'groupedSubjects',
        'charts', 'ranks','examCount','sumOfExamMax','schoolName'
    ));
}
    public function reportCardSetting($client,Request $request)
    {
        $subjects      = Subject::all();
        $schoolclasses = SchoolClass::all();
        return view('dashboard.exam.report_card_setting',compact(['client','subjects','schoolclasses']));
    }


    public function submitReportCardSetting(Request $request)
    {
         // Validate the incoming request
         $request->validate([
            'name' => 'required|string|unique:report_card_settings,name',
            'classes' => 'required|array',
            'stream' => 'required|string',
            'subjects' => 'required|array',
            'ut_or_internal_marks' => 'required|array',
            'term_or_external_marks' => 'required|array',
            'sequence_no' => 'required|array',
        ]);


        // Process each subject
        foreach ($request->input('subjects') as $key => $subject) {

            ReportCardSetting::insert([
                                 'name'                    => $request->input('name'),
                                 'stream'                  => $request->input('stream'),
                                 'added_by'                =>  auth()->user() ? auth()->user()->id : null,
                                 'classes'                 => implode(',', $request->input('classes')),
                                 'ut_or_internal_marks'    => $request->input('ut_or_internal_marks')[$key],
                                 'term_or_external_marks'  => $request->input('term_or_external_marks')[$key],
                                 'sequence_no'             => $request->input('sequence_no')[$key],
                                 'subject'                 => $subject,
                                 'created_at'              => now(), // Set the current date and time
            ]);
        }

        // Redirect to a success page or return a response
        return redirect()->back()->with('success', 'Report card setting saved successfully.');
    }

    public function viewMarks($client)
    {
        $marks = ResultMark::with('student')
                             ->orderBy('class')
                             ->orderBy('roll_no')
                             ->get();

        return view('dashboard.exam.view_marks',compact(['client','marks']));
    }


    public function updateMarks(Request $request)
    {
        $data  = $request->all();
        $mark = ResultMark::find($data['id']);
        // Update the attributes
        $mark->ut_1_or_internal_1_marks = $data['ut_1_or_internal_1_marks'];
        $mark->ut_2_or_internal_2_marks = $data['ut_2_or_internal_2_marks'];
        $mark->term_1_or_external_1_marks = $data['term_1_or_external_1_marks'];
        $mark->term_2_or_external_2_marks = $data['term_2_or_external_2_marks'];
        // Save the changes
        $mark->save();
        return redirect()->back()->with('success', 'Report card setting saved successfully.');
    }


    public function createExam($client,Request $request)
    {
         $subjects      = Subject::all();
        $schoolclasses = SchoolClass::all();
        $sections      = config('constants.SECTIONS', []);
        $mediums       = config('constants.MEDIUM', []);
        $sides         = config('constants.SIDE', []);
        $streams       = config('constants.STREAM', []);
        return view('dashboard.exam.create_exam',compact(['client','subjects','schoolclasses','sections','mediums','sides','streams']));
    }

    public function createNewExam($client,Request $request)
    {
         $subjects      = Subject::all();
        $schoolclasses = SchoolClass::all();
        $sections      = config('constants.SECTIONS', []);
        $mediums       = config('constants.MEDIUM', []);
        $sides         = config('constants.SIDE', []);
        $streams        = config('constants.STREAM', []);
        $examTypes     = ExamType::all();
        return view('dashboard.exam.create_new_exam',compact(['client','subjects','schoolclasses','sections','mediums','sides','streams','examTypes']));
    }


      public function storeExam(Request $request, $client)
{
    DB::beginTransaction(); // Start a transaction
    $examId = $request->input('exam_id');
    $forClasses = implode(',', $request->input('classes'));


    try {
        // Common exam data
        $examData = [
            'exam_name' => $request->input('exam_name'),
            'exam_type' => $request->input('exam_type'),
            'status' => $request->input('status'),
            'board' => $request->input('board'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'section' => $request->input('section'),
            'stream' => $request->input('stream'),
            'side' => $request->input('side'),
            'medium' => $request->input('medium'),
            'for_classes' => $forClasses,
            'shift1_start_time' => $request->input('shift1_start_time'),
            'shift1_end_time' => $request->input('shift1_end_time'),
            'shift2_start_time' => $request->input('shift2_start_time'),
            'shift2_end_time' => $request->input('shift2_end_time'),
            'total_marks' => $request->input('total_marks'),
            'session' => getCurrentSession(),
        ];

        if ($examId) {
            // Update existing exam
            $exam = Exam::findOrFail($examId);
            $exam->update($examData);

            // Remove existing subjects
            ExamSubjectSetting::where('exam_id', $examId)->delete();
        } else {
            // Create new exam
            $examData['created_by'] = auth()->id();
            $examData['exam_slug'] = createUniqueSlug($examData['exam_name'], new Exam(), 'exam_slug');
            $exam = Exam::create($examData);
        }

        // Save subjects
        if ($request->has('subjects') && !empty($request->input('subjects'))) {
            $index = 1;
            foreach ($request->input('subjects') as $subject) {
                $examDate = \Carbon\Carbon::parse($subject['date']);
                $examDay = $examDate->format('l');
                //dd($examDate,$examDay);
                // Store the shift selected in the frontend
                $shift = $subject['shift'] ?? 'SHIFT1';

                ExamSubjectSetting::create([
                    'exam_id' => $exam->id,
                    'exam_slug' => $exam->exam_slug,
                    'subject_id' => $subject['subject'],
                    'theory_max_marks' => $subject['theory_marks'] ?? 0,
                    'practical_max_marks' => $subject['practical_marks'] ?? 0,
                    'exam_date' => $subject['date'],
                    'exam_day' => $examDay,
                    'shift' => $shift,
                    'start_time' => $shift === '1' ? $request->input('shift1_start_time') : $request->input('shift2_start_time'),
                    'end_time' => $shift === '1' ? $request->input('shift1_end_time') : $request->input('shift2_end_time'),
                    'created_by' => auth()->id(),
                    'session' => getCurrentSession(),
                    'subject_sequance' => $index,
                    'is_grading' => $subject['is_grading'] ?? 0,
                ]);

                $index++;
            }
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Exam and subjects saved successfully.',
        ]);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'success' => false,
            'errors' => $e->getMessage()
        ], 422);
    }
}

    public function examList(Request $request, $client)
    {
       $exam_records = Exam::where('session', getCurrentSession())
    ->latest()
    ->get();

return response()->json(["data" => $exam_records]);
    }



// Fetch details of a specific exam by ID
public function getExamDetails($client, $id)
{
    // Fetch the exam by ID and client
    $exam = Exam::with(['subjects'])->findOrFail($id);
    $subjectList      = Subject::all();
   $classes = SchoolClass::whereIn('class_slug', explode(',', $exam->for_classes))
            ->orderBy('id', 'ASC') // ID ke hisaab se sort karne ke liye
            ->pluck('class_name')
            ->toArray();

    // If the exam exists, return the details with subjects
    if ($exam) {
           $shift1 = Carbon::parse($exam->shift1_start_time)->format('h:i A')
        . ' To ' .
        Carbon::parse($exam->shift1_end_time)->format('h:i A');

        $shift2 = Carbon::parse($exam->shift2_start_time)->format('h:i A')
                . ' To ' .
                Carbon::parse($exam->shift2_end_time)->format('h:i A');

        return response()->json([
            'success' => true,
            'exam' => [
                'exam_id' => $exam->id,
                'exam_name' => $exam->exam_name,
                'exam_type' => $exam->exam_type,
                'status' => $exam->status,
                'board' => $exam->board,
                'start_date' => $exam->start_date,
                'end_date' => $exam->end_date,
                'for_classes' => $exam->for_classes,
                'subjects' => $exam->subjects, // Assuming the 'subjects' relation is defined in the Exam model
                'subjectList' => $subjectList,
                'class_names' => !empty($classes) ? implode(',', $classes) : 'No classes available',
                'section' => $exam->section,
                'medium' => $exam->medium,
                'stream' => $exam->stream,
                'side' => $exam->side,
                'shift1_start_time' => $exam->shift1_start_time,
                'shift1_end_time' => $exam->shift1_end_time,
                'shift2_start_time' => $exam->shift2_start_time,
                'shift2_end_time' => $exam->shift2_end_time,
                'total_marks' => $exam->total_marks,
                'shift1' => $shift1,
                'shift2' => $shift2
            ]
        ]);
    } else {
        // If the exam is not found, return a 404 response
        return response()->json([
            'success' => false,
            'message' => 'Exam not found'
        ], 404);
    }
}

 public function uploadExamMarks($client, Request $request)
    {
        $subjects      = Subject::all();
        $schoolclasses = SchoolClass::all();
        $exams         = Exam::where('session', getCurrentSession())->get();
        return view('dashboard.exam.upload_marks', compact(['client', 'subjects', 'schoolclasses', 'exams']));
    }

public function submitStudentMarks(Request $request)
    {
        // Validate the request
        try {
            $validatedData = $request->validate([
                'class' => 'required',
                'section' => 'required',
                'exam' => 'required',
                'subject' => 'required',
                'practical_max_marks' => 'required',
                'theory_max_marks' => 'required',
                'theory_marks.*'        => 'nullable|numeric|min:0|max:' . $request->input('theory_max_marks'),
                'practical_marks.*'     => 'nullable|numeric|min:0|max:' . $request->input('practical_max_marks'),
                'grading.*' => 'nullable|string',
                'remarks.*' => 'nullable|string',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $e->validator->errors(),
            ], 422);
        }

        // Extract the common data from the request
        $class = $request->input('class');
        $examId = $request->input('exam');
        $subjectSlug = $request->input('subject');
        $theoryMaxMarks = $request->input('theory_max_marks');
        $practicalMaxMarks = $request->input('practical_max_marks');
        $createdBy = Auth::user()->id;
        $updatedBy = Auth::user()->id;
        $session = getCurrentSession();

        try {
            // Fetch exam and subject details
            $exam = Exam::where("exam_slug", $examId)
                ->where("session", $session)
                ->firstOrFail(); // Use firstOrFail to automatically throw an exception if not found

            $subject = Subject::where("slug", $subjectSlug)->firstOrFail(); // Use firstOrFail here too

            // Loop through the students' marks and save them
            foreach ($request->theory_marks as $studentId => $theoryMarks) {
                $student = Student::where('roll_no', $studentId)->first();

                if ($student) {
                    // Check if the student has a marksheet for the session, if not, create one
                    $studentObj = StudentMarksheet::where('roll_no', $studentId)
                        ->where('session', $session)
                        ->first();

                    if (!$studentObj) {
                        StudentMarksheet::create([
                            'roll_no' => $student->roll_no,
                            'name' => getFullName($student->first_name, $student->middle_name, $student->last_name),
                            'father_name' => $student->father_name,
                            'class' => $student->class,
                            'section' => $student->section,
                            'mother_name' => $student->mother_name,
                            'dob' => $student->dob,
                            'address' => $student->address,
                            'pic' => $student->pic,
                            'session' => $session,
                        ]);
                    }

                    ExamMark::updateOrCreate(
                        [
                            'roll_no' => $studentId,
                            'exam_id' => $exam->id,
                            'subject_slug' => $subject->slug,
                            'session' => $session,
                        ],
                        [
                            'class' => $student->class,
                            'section' => $student->section,
                            'exam_slug' => $exam->exam_slug,
                            'subject_name' => $subject->subject_name,
                            'theory_max_marks' => $theoryMaxMarks,
                            'theory_obtain_marks' => $theoryMarks,
                            'practical_max_marks' => $practicalMaxMarks,
                            'practical_obtain_marks' => $request->practical_marks[$studentId] ?? null,
                            'created_by' => $createdBy,
                            'updated_by' => $createdBy,
                            'remarks' => $request->remarks[$studentId] ?? null,
                            'grade' => $request->grading[$studentId] ?? null,
                        ]
                    );
                }
            }

            // Return a success response
            return response()->json(['message' => 'Marks submitted successfully.']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Exam or subject not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while submitting marks.'], 500);
        }
    }

      public function generateAdmitCard($client, Request $request)
    {
        $classes  = SchoolClass::all();
        $session  = getCurrentSession();
        $students = Student::where('class','ONE')->get();
        $sections      = config('constants.SECTIONS', []);
        $mediums       = config('constants.MEDIUM', []);
        $sides         = config('constants.SIDE', []);
        $streams        = config('constants.STREAM', []);
        return view('dashboard.exam.generate_admit_card', compact(['client','classes','students','session','sections','sides','mediums','streams']));
    }

      public function examDeskSlipOfStudents($client, Request $request)
    {
        $schoolclasses = SchoolClass::where('active_status','YES')->get();
        return view('dashboard.exam.ExamStudentDeskSlip', compact(['client','schoolclasses']));
    }

    public function newExamMarksView(Request $request, $client)
    {
        $schoolclasses = SchoolClass::all();
        $exams         = Exam::where('session', getCurrentSession())->get();
        return view('dashboard.exam.new_veiw_marks', compact(['client', 'schoolclasses', 'exams']));
    }

    public function printExamResult(Request $request, $client, $roll_no)
    {
        // Validate incoming request parameters
        $request->validate([
            'class'   => 'required',
            'section' => 'required',
            'session' => 'required',
        ]);

        // Fetch school information
        $school = getSchoolInfo($client);

        // $students = Student20242025::where('class', $request->class)
        //                         ->where('section', $request->section)
        //                         ->get();
        $students = Student20242025::where('class', $request->class)
                                ->where('section', $request->section)
                                ->get();
        $studentResults = [];
        foreach($students as $student)
        {
            $data               = ($request->class == 'NINE' || $request->class == 'ELEVEN') ? $this->getResultDataForSenior($request->class, $student, $request->section, $request->session, $roll_no) : $this->getResultData($request->class, $student, $request->section, $request->session, $roll_no);
            $student            = $student;
            $studentResults[]   = $data;
        }
       $ranked =  getStudentRankingsAsArray($request->class,$request->section);

       // dd($studentResults[0]);
        if ($request->class === 'ELEVEN' || $request->class === 'NINE') {
            // Return the view with necessary data result_for_senior
            return view('dashboard.exam.result_for_senior', compact(
                'client',
                'studentResults',
                'school',
                'ranked'
            ));
        }else
        {
               // Return the view with necessary data
               return view('dashboard.exam.printExamResult', compact(
                'client',
                'studentResults',
                'school',
                'ranked'
            ));
        }
    }



    public function getResultData($class, $student, $section, $session, $roll_no)
    {
        // Fetch student record; return error if not found
        // $student = Student::where('roll_no', $roll_no)->first();
        if (!$student) {
            return back()->with('error', 'Student not found.');
        }

        // Selected session from request
        $selectedSession = $session;

        // Get exams associated with the selected session and class, ordered by created_at
        $exams = Exam::where('session', $selectedSession)
            ->whereRaw("FIND_IN_SET(?, for_classes)", [$class])
            ->orderBy('start_date', 'asc') // Change 'desc' to 'asc' if you want oldest first
            ->get(['exam_name', 'exam_slug'])
            ->toArray();


        // If no exams found, return with a message
        if (empty($exams)) {
            return back()->with('error', 'No exams found for the selected session.');
        }

        // Fetch subject IDs linked to the exams in this session
        $subjectNames = ExamSubjectSetting::where('session', $selectedSession)
            ->whereIn('exam_slug', collect($exams)->pluck('exam_slug')->toArray())
            ->orderBy('subject_sequance')
            ->distinct()
            ->pluck('subject_id')
            ->toArray();

        // Ensure we have subject data
        if (empty($subjectNames)) {
            return back()->with('error', 'No subjects found for the selected exams.');
        }

        // Convert student's subjects_group from JSON to an array
        $studentSubjects = json_decode($student->subjects_group, true);

        // Validate if studentSubjects is an array
        if (!is_array($studentSubjects) || empty($studentSubjects)) {
            return back()->with('error', 'Student has no subjects assigned.');
        }

        // Get only the common subjects between student and exam subjects
        $studentSubjects = array_intersect($subjectNames, $studentSubjects);

        // If no common subjects found, return with a message
        if (empty($studentSubjects)) {
            return back()->with('error', 'No matching subjects found for the student and selected exams.');
        }

        // Fetch max marks for each exam
        $examData = [];
        foreach ($exams as $exam) {
            $maxMarks = ExamSubjectSetting::where('session', $selectedSession)
                ->where('exam_slug', $exam['exam_slug'])
                ->max('theory_max_marks'); // Get the highest max marks for the exam

            // Store in array
            $examData[] = [
                'exam'       => $exam['exam_name'],
                'exam_slug'  => $exam['exam_slug'],
                'max-marks'  => $maxMarks ?? 0, // Default to 0 if no max marks found
            ];
        }


        // Fetch marks for each exam and subject
        $examResults = [];
        $gradingSubjects = [];

        foreach ($exams as $exam) {
            $examSlug = $exam['exam_slug'];

            // Get subjects for the current exam
            $subjects = ExamSubjectSetting::where('session', $selectedSession)
                ->where('exam_slug', $examSlug)
                ->whereIn('subject_id', $studentSubjects) // Only include subjects assigned to the student
                ->get(['subject_id', 'is_grading']);

            // Prepare subject marks data
            $subjectMarks = [];

            $total = 0;
            $totalTheoryMaxMarks = 0;
            foreach ($subjects as $subject) {
                // Fetch obtained marks for the student in this subject and exam
                $marks = ExamMark::where([
                    'exam_slug'  => $examSlug,
                    'roll_no' => $student->roll_no,
                    'subject_slug' => $subject->subject_id
                ])->first(['theory_obtain_marks', 'practical_obtain_marks', 'grade','theory_max_marks']);


                if ($subject->is_grading == 1) {
                    $gradingSubjects[] = $subject->subject_id;
                } else {
                    $total += $marks->theory_obtain_marks ?? 0;
                    $totalTheoryMaxMarks += $marks->theory_max_marks ?? 0;
                }

                // Store marks with subject name
                $subjectMarks[$subject->subject_id] = $subject->is_grading == 1 ? $marks->grade : ($marks->theory_obtain_marks ?? 0);
            }
            $subjectMarks['Total'] = $total;
            $subjectMarks['totalTheoryMaxMarks'] = $totalTheoryMaxMarks;
            // Store using exam_slug as key
            $examResults[$examSlug] = $subjectMarks;
        }


        /************************************************************ */
        // ðŸ”¥ **Step 1: Extract Unique Subjects (Excluding "Total")**
        $allSubjects = [];
        foreach ($examResults as $subjectMarks) {
            foreach (array_keys($subjectMarks) as $subject) {
                if ($subject !== 'Total') { // Exclude "Total"
                    $allSubjects[] = $subject;
                }
            }
        }
        $allSubjects = array_unique($allSubjects); // Remove duplicates
        $allSubjects = array_values($allSubjects); // Reindex the array

        // ðŸ”¥ **Step 2: Reorder $allSubjects Based on $studentSubjects**
        $studentSubjects = array_values($studentSubjects); // Ensure indexing is correct
        $allSubjects = array_intersect($studentSubjects, $allSubjects); // Keep order of studentSubjects
        $gradingSubjects = array_unique($gradingSubjects);

        // ðŸ”¥ **Step 3: Structure Dataset for Chart (Excluding "Total")**
        $dataset = [];

        foreach ($examResults as $examSlug => $marksData) {
            $marksArray = [];
            foreach ($allSubjects as $subject) {
                if (!in_array($subject, $gradingSubjects)) {
                    $marksArray[] = $marksData[$subject] ?? 0; // If marks missing, default to 0
                }
            }

            $exam = Exam::where('exam_slug', $examSlug)->first();
            $dataset[] = [
                'name' => ucfirst($exam->exam_name), // Test name
                'data' => $marksArray
            ];
        }

        /******************************************************** */
        $graphSubjects =  array_diff($allSubjects, $gradingSubjects);
        $chart = getChartForStudent($graphSubjects, $dataset);
        $orderSubjects = getOrderedSubjects($student->class, $student->section, 'ALL', $studentSubjects);


        $data = [
            'student'           => $student,
            'selectedSession'   => $selectedSession,
            'studentSubjects'   => $orderSubjects,
            'examData'          => $examData,
            'examResults'       => $examResults,
            'chart'             => $chart,
            'gradingSubjects'   => $gradingSubjects
        ];

        return $data;
    }

    public function getResultDataForSenior($class, $student, $section, $session, $roll_no)
    {
        // Fetch student record; return error if not found
        // $student = Student::where('roll_no', $roll_no)->first();
        if (!$student) {
            return back()->with('error', 'Student not found.');
        }

        // Selected session from request
        $selectedSession = $session;

        // Get exams associated with the selected session and class, ordered by created_at
        $exams = Exam::where('session', $selectedSession)
            ->whereRaw("FIND_IN_SET(?, for_classes)", [$class])
            ->orderBy('start_date', 'asc') // Change 'desc' to 'asc' if you want oldest first
            ->get(['exam_name', 'exam_slug'])
            ->toArray();


        // If no exams found, return with a message
        if (empty($exams)) {
            return back()->with('error', 'No exams found for the selected session.');
        }

        // Fetch subject IDs linked to the exams in this session
        $subjectNames = ExamSubjectSetting::where('session', $selectedSession)
            ->whereIn('exam_slug', collect($exams)->pluck('exam_slug')->toArray())
            ->orderBy('subject_sequance')
            ->distinct()
            ->pluck('subject_id')
            ->toArray();

        // Ensure we have subject data
        if (empty($subjectNames)) {
            return back()->with('error', 'No subjects found for the selected exams.');
        }

        // Convert student's subjects_group from JSON to an array
        $studentSubjects = json_decode($student->subjects_group, true);

        // Validate if studentSubjects is an array
        if (!is_array($studentSubjects) || empty($studentSubjects)) {
            return back()->with('error', 'Student has no subjects assigned.');
        }

        // Get only the common subjects between student and exam subjects
        $studentSubjects = array_intersect($subjectNames, $studentSubjects);

        // If no common subjects found, return with a message
        if (empty($studentSubjects)) {
            return back()->with('error', 'No matching subjects found for the student and selected exams.');
        }

        // Fetch max marks for each exam
        $examData = [];
        foreach ($exams as $exam) {
            $maxTheoryMarks = ExamSubjectSetting::where('session', $selectedSession)
                ->where('exam_slug', $exam['exam_slug'])
                ->max('theory_max_marks'); // Get the highest max marks for the exam

            $maxPracticalMarks = ExamSubjectSetting::where('session', $selectedSession)
            ->where('exam_slug', $exam['exam_slug'])
            ->max('practical_max_marks'); // Get the highest max marks for the exam

            // Store in array
            $examData[] = [
                'exam'       => $exam['exam_name'],
                'exam_type'  => "Theory",
                'exam_slug'  => $exam['exam_slug'],
                'max-marks'  => $maxTheoryMarks ?? 0, // Default to 0 if no max marks found
            ];

            // Store in array
            $examData[] = [
                'exam'       => $exam['exam_name'],
                'exam_type'  => "Practical",
                'exam_slug'  => $exam['exam_slug'],
                'max-marks'  => $maxPracticalMarks ?? 0, // Default to 0 if no max marks found
            ];
    }


        // Fetch marks for each exam and subject
        $examResults = [];


        foreach ($exams as $exam) {
            $examSlug = $exam['exam_slug'];

            // Get subjects for the current exam
            $subjects = ExamSubjectSetting::where('session', $selectedSession)
                ->where('exam_slug', $examSlug)
                ->whereIn('subject_id', $studentSubjects) // Only include subjects assigned to the student
                ->get(['subject_id', 'is_grading']);

            // Prepare subject marks data
            $subjectMarks = [];

            $theoryTotal = 0;
            $pracTotal = 0;
            $theoryMaxTotal = 0;
            $practicalMaxMarks = 0;
            foreach ($subjects as $subject) {
                // Fetch obtained marks for the student in this subject and exam
                $marks = ExamMark::where([
                    'exam_slug'  => $examSlug,
                    'roll_no' => $student->roll_no,
                    'subject_slug' => $subject->subject_id
                ])->first(['theory_obtain_marks', 'practical_obtain_marks', 'grade','theory_max_marks','practical_max_marks']);

                $theoryTotal += $marks ? $marks->theory_obtain_marks ?? 0  : 0 ;
                $pracTotal += $marks ? $marks->practical_obtain_marks ?? 0  : 0 ;

                $theoryMaxTotal += $marks ? $marks->theory_max_marks ?? 0 : 0;
                $practicalMaxMarks += $marks ? $marks->practical_max_marks ?? 0 : 0;
                // Store marks with subject name
                $subjectMarks['theory'][$subject->subject_id] = $marks ? $marks->theory_obtain_marks ?? 0 : 0;
                $subjectMarks['practical'][$subject->subject_id] = $marks ? $marks->practical_obtain_marks ?? 0 : 0;
                $subjectMarks['theory_max'][$subject->subject_id] = $marks ? $marks->theory_max_marks ?? 0 : 0;
                $subjectMarks['practical_max'][$subject->subject_id] = $marks ? $marks->practical_max_marks ?? 0 : 0;
            }
            $subjectMarks['TheoryTotal'] = $theoryTotal;
            $subjectMarks['PracticalTotal'] = $pracTotal;
            $subjectMarks['Theory_Max_Total'] = $theoryMaxTotal;
            $subjectMarks['Practical_Max_Total'] = $practicalMaxMarks;

            // Store using exam_slug as key
            $examResults[$examSlug] = $subjectMarks;
        }

         //dd($examResults);

        /************************************************************ */
        // ðŸ”¥ **Step 1: Extract Unique Subjects (Excluding "Total")**
        $allSubjects = [];

        foreach ($examResults as $subjectMarks) {

            foreach (array_keys($subjectMarks['theory']) as $subject) {
                if ($subject !== 'Total') { // Exclude "Total"
                    $allSubjects[] = $subject;
                }
            }
        }
        $allSubjects = array_unique($allSubjects); // Remove duplicates
        $allSubjects = array_values($allSubjects); // Reindex the array

        // ðŸ”¥ **Step 2: Reorder $allSubjects Based on $studentSubjects**
        $studentSubjects = array_values($studentSubjects); // Ensure indexing is correct
        $allSubjects = array_intersect($studentSubjects, $allSubjects); // Keep order of studentSubjects


        // ðŸ”¥ **Step 3: Structure Dataset for Chart (Excluding "Total")**
        $dataset = [];

        foreach ($examResults as $examSlug => $marksData) {

            $marksArray = [];

            foreach ($allSubjects as $subject) {
                    $marksArray[] = ($marksData['theory'][$subject] ?? 0)+ ($marksData['practical'][$subject] ?? 0); // If marks missing, default to 0
            }

            $exam = Exam::where('exam_slug', $examSlug)->first();
            $dataset[] = [
                'name' => ucfirst($exam->exam_name), // Test name
                'data' => $marksArray
            ];
        }

        //dd($dataset);
        /******************************************************** */
        //$graphSubjects =  array_diff($allSubjects, $gradingSubjects);
        $chart = getChartForStudent($allSubjects, $dataset);
        $orderSubjects = getOrderedSubjects($student->class, $student->section, $student->side, $studentSubjects);


        $data = [
            'student'           => $student,
            'selectedSession'   => $selectedSession,
            'studentSubjects'   => $orderSubjects,
            'examData'          => $examData,
            'examResults'       => $examResults,
            'chart'             => $chart
        ];

        return $data;
    }
    public function duplicateExam(Request $request, $client)
{
    DB::beginTransaction();

    try {
        $request->validate([
            'original_exam_id'   => 'required|exists:exams,id',
            'exam_name'          => 'required|string',
            'exam_type'          => 'required|string',
        ]);

        // Load exam with subjects
        $oldExam = Exam::with('subjects')->findOrFail($request->original_exam_id);


        /* ===============================
         | 1️⃣ CREATE NEW EXAM
         ===============================*/
        $newExam = Exam::create([
            'exam_name' => $request->exam_name,
            'exam_type' => $request->exam_type,
            'status' => $oldExam->status,
            'board' => $oldExam->board,
            'start_date' => $oldExam->start_date,
            'end_date' => $oldExam->end_date,
            'section' => $oldExam->section,
            'stream' => $oldExam->stream,
            'side' => $oldExam->side,
            'medium' => $oldExam->medium,
            'for_classes' => $oldExam->for_classes,
            'shift1_start_time' => $oldExam->shift1_start_time,
            'shift1_end_time' => $oldExam->shift1_end_time,
            'shift2_start_time' => $oldExam->shift2_start_time,
            'shift2_end_time' => $oldExam->shift2_end_time,
            'total_marks' => $oldExam->total_marks,
            'session' => getCurrentSession(),
            'created_by' => auth()->id(),
            'exam_slug' => createUniqueSlug(
                $request->exam_name,
                new Exam(),
                'exam_slug'
            ),
        ]);

        /* ===============================
         | 2️⃣ DUPLICATE SUBJECT SETTINGS
         ===============================*/
        $index = 1;

        foreach ($oldExam->subjects as $subject) {
            ExamSubjectSetting::create([
                'exam_id' => $newExam->id,
                'exam_slug' => $newExam->exam_slug,
                'subject_id' => $subject->subject_id,
                'theory_max_marks' => $subject->theory_max_marks,
                'practical_max_marks' => $subject->practical_max_marks,
                'exam_date' => $subject->exam_date,
                'exam_day' => $subject->exam_day,
                'shift' => $subject->shift,
                'start_time' => $subject->shift == '1'
                    ? $newExam->shift1_start_time
                    : $newExam->shift2_start_time,
                'end_time' => $subject->shift == '1'
                    ? $newExam->shift1_end_time
                    : $newExam->shift2_end_time,
                'created_by' => auth()->id(),
                'session' => getCurrentSession(),
                'subject_sequance' => $index,
                'is_grading' => $subject->is_grading,
            ]);

            $index++;
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Exam duplicated successfully',
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        //dd($e->getMessage());
        return response()->json([
            'success' => false,
            'errors' => $e->getMessage(),
        ], 422);
    }
}


    public function addExamType(Request $request,$client)
    {
        $examTypes = ExamType::all();
        return view('dashboard.exam.add_exam_type',compact(['client','examTypes']));
    }

   public function storeExamType(Request $request, $client) {
    changeDB($client);

    $id = $request->input('type_id');

    // 1. Validate Name (Ignore current ID if updating)
    $request->validate([
        'exam_name' => 'required|unique:exam_type,exam_name,' . $id
    ], [
        'exam_name.unique' => 'This Exam Type already exists.'
    ]);

    if ($id) {
        // --- UPDATE CASE ---
        $examType = ExamType::find($id);
        if (!$examType) {
            return response()->json(['success' => false, 'message' => 'Record not found'], 404);
        }

        // Only update the Name, keep the original Slug
        $examType->exam_name = $request->exam_name;
        $examType->save();

        $message = 'Exam Type name updated successfully!';
    } else {
        // --- CREATE CASE ---
        $slug = strtoupper(str_replace(' ', '_', $request->exam_name));

        // Final check to ensure slug isn't duplicated either
        $exists = ExamType::where('exam_slug', $slug)->exists();
        if ($exists) {
            return response()->json(['success' => false, 'message' => 'A similar exam slug already exists.'], 422);
        }

        ExamType::create([
            'exam_name' => $request->exam_name,
            'exam_slug' => $slug
        ]);

        $message = 'Exam Type created successfully!';
    }

    return response()->json(['success' => true, 'message' => $message]);
}

    public function MixSeatingArrangement(Request $request, $client)
    {
        changeDB($client);

        $classFilters = $request->class_filters; // Naya structure array
        $classes = $request->classes; // Fallback

        if (empty($classFilters) && empty($classes)) {
            return response()->json([]);
        }

        $studentsByClass = [];

        if (!empty($classFilters)) {
            foreach ($classFilters as $filter) {
                $classSlug = $filter['class_slug'] ?? null;
                if (!$classSlug) continue;

                $query = \Illuminate\Support\Facades\DB::table('students')
                            ->where('class', $classSlug)
                            ->whereNull('deleted_at');

                if (isset($filter['section']) && $filter['section'] != 'ALL') {
                    $query->where('section', $filter['section']);
                }
                if (isset($filter['medium']) && $filter['medium'] != 'ALL') {
                    $query->where('medium', $filter['medium']);
                }
                if (isset($filter['stream']) && $filter['stream'] != 'ALL') {
                    $query->where('stream', $filter['stream']);
                }
                if (isset($filter['side']) && $filter['side'] != 'ALL') {
                    $query->where('side', $filter['side']);
                }
                if (isset($filter['gender']) && $filter['gender'] != 'ALL') {
                    $query->where('gender', $filter['gender']);
                }

                $students = $query->orderBy('student_full_name', 'asc')
                                  ->select('id', 'student_full_name as name', 'class', 'section', 'roll_no', 'class_roll_no', 'medium', 'side', 'father_name', 'gender')
                                  ->get()
                                  ->toArray();

                if (count($students) > 0) {
                    $studentsByClass[$classSlug] = $students;
                }
            }
        } else {
            // Fallback for old requests
            $section = $request->section ?? 'ALL';
            $medium  = $request->medium ?? 'ALL';

            foreach ($classes as $classSlug) {
                $query = \Illuminate\Support\Facades\DB::table('students')->where('class', $classSlug)->whereNull('deleted_at');
                if ($section != 'ALL') $query->where('section', $section);
                if ($medium != 'ALL') $query->where('medium', $medium);
                $students = $query->orderBy('student_full_name', 'asc')->select('id', 'student_full_name as name', 'class', 'section', 'roll_no', 'class_roll_no', 'medium', 'side', 'father_name', 'gender')->get()->toArray();
                if (count($students) > 0) {
                    $studentsByClass[$classSlug] = $students;
                }
            }
        }

        $arrangedStudents = [];

        // Greedily pick students to avoid adjacent same-class students
        $lastClass = null;

        while (true) {
            $maxRemaining = 0;
            $selectedClass = null;

            // Sabse zyada remaining students wali class dhundho jo lastClass na ho
            foreach ($studentsByClass as $classSlug => $students) {
                $remaining = count($students);
                if ($remaining > 0 && $classSlug !== $lastClass && $remaining > $maxRemaining) {
                    $maxRemaining = $remaining;
                    $selectedClass = $classSlug;
                }
            }

            // Agar koi different class nahi mili (matlab sirf ek hi class bachi hai), toh kisi ko bhi le lo
            if ($selectedClass === null) {
                foreach ($studentsByClass as $classSlug => $students) {
                    if (count($students) > 0) {
                        $selectedClass = $classSlug;
                        break;
                    }
                }
            }

            if ($selectedClass === null) {
                break; // Sab bachhe arrange ho gaye
            }

            $arrangedStudents[] = array_shift($studentsByClass[$selectedClass]);
            $lastClass = $selectedClass;
        }

        return response()->json($arrangedStudents);
    }

    public function generateMixSeating(Request $request, $client)
    {
        changeDB($client);

        $classFilters = $request->class_filters; // Naya structure array
        $classes = $request->classes; // Fallback

        if (empty($classFilters) && empty($classes)) {
            return response()->json([]);
        }

        $studentsByClass = [];

        if (!empty($classFilters)) {
            // 1. Har ek class ke active students fetch karo unke dynamic filters ke hisab se
            foreach ($classFilters as $filter) {
                $classSlug = $filter['class_slug'] ?? null;
                if (!$classSlug) continue;

                $query = \Illuminate\Support\Facades\DB::table('students')
                            ->where('class', $classSlug)
                            ->whereNull('deleted_at');

                if (isset($filter['section']) && $filter['section'] != 'ALL') {
                    $query->where('section', $filter['section']);
                }
                if (isset($filter['medium']) && $filter['medium'] != 'ALL') {
                    $query->where('medium', $filter['medium']);
                }
                if (isset($filter['stream']) && $filter['stream'] != 'ALL') {
                    $query->where('stream', $filter['stream']);
                }
                if (isset($filter['side']) && $filter['side'] != 'ALL') {
                    $query->where('side', $filter['side']);
                }
                if (isset($filter['gender']) && $filter['gender'] != 'ALL') {
                    $query->where('gender', $filter['gender']);
                }

                $students = $query->orderBy('student_full_name', 'asc')
                                  ->select('id', 'student_full_name as name', 'class', 'section', 'roll_no', 'class_roll_no', 'medium', 'side', 'father_name', 'gender')
                                  ->get()
                                  ->toArray();

                if (count($students) > 0) {
                    $studentsByClass[$classSlug] = $students;
                }
            }
        } else {
            // Fallback for old requests
            $section = $request->section ?? 'ALL';
            $medium  = $request->medium ?? 'ALL';

            foreach ($classes as $classSlug) {
                $query = \Illuminate\Support\Facades\DB::table('students')->where('class', $classSlug)->whereNull('deleted_at');
                if ($section != 'ALL') $query->where('section', $section);
                if ($medium != 'ALL') $query->where('medium', $medium);
                $students = $query->orderBy('student_full_name', 'asc')->select('id', 'student_full_name as name', 'class', 'section', 'roll_no', 'class_roll_no', 'medium', 'side', 'father_name', 'gender')->get()->toArray();
                if (count($students) > 0) {
                    $studentsByClass[$classSlug] = $students;
                }
            }
        }

        $arrangedStudents = [];

        // Greedily pick students to avoid adjacent same-class students
        $lastClass = null;

        while (true) {
            $maxRemaining = 0;
            $selectedClass = null;

            // Sabse zyada remaining students wali class dhundho jo lastClass na ho
            foreach ($studentsByClass as $classSlug => $students) {
                $remaining = count($students);
                if ($remaining > 0 && $classSlug !== $lastClass && $remaining > $maxRemaining) {
                    $maxRemaining = $remaining;
                    $selectedClass = $classSlug;
                }
            }

            // Agar koi different class nahi mili (matlab sirf ek hi class bachi hai), toh kisi ko bhi le lo
            if ($selectedClass === null) {
                foreach ($studentsByClass as $classSlug => $students) {
                    if (count($students) > 0) {
                        $selectedClass = $classSlug;
                        break;
                    }
                }
            }

            if ($selectedClass === null) {
                break; // Sab bachhe arrange ho gaye
            }

            $arrangedStudents[] = array_shift($studentsByClass[$selectedClass]);
            $lastClass = $selectedClass;
        }

        return response()->json($arrangedStudents);
    }


}
