<?php
namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Models\ClassSubjectCourseDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ExamSyllabus;
use App\Models\ExamSyllabusChapter;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\SubjectChapter;
use App\Models\StudentCopyCheck;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
class CourseUploadController extends Controller
{
public function storeCourse(Request $request, $client)
{
    changeDB($client);
    
    $request->validate([
        'staff_id' => 'required',
        'class_slug' => 'required',
        'subject_slug' => 'required',
        'chapters' => 'required|array|min:1',
    ]);

    try {
        return DB::transaction(function () use ($request) {
            
            // 1. Main Course Detail ko Update ya Create karein
            $course = ClassSubjectCourseDetail::updateOrCreate(
                [
                    'class_slug'   => $request->class_slug,
                    'section'      => $request->section,
                    'subject_slug' => $request->subject_slug,
                    'subject_part' => $request->subject_part,
                    'medium'       => $request->medium,
                    'stream'       => $request->stream,
                ],
                [
                    'staff_id'     => $request->staff_id,
                    'side'         => $request->side,
                    'book_name'    => $request->book_name,
                    'subject_alias'=> $request->subject_alias,
                    'updated_by'   => $request->staff_id,
                    'session'      => getCurrentSession()
                ]
            );

            // Agar naya record hai toh created_by set karein
            if ($course->wasRecentlyCreated) {
                $course->update(['created_by' => $request->staff_id]);
            }

            // 2. CHAPTER REMOVAL LOGIC (The "Sync" Approach)
            // Pehle purane saare chapters delete kar dein jo is course se jude hain
            $course->chapters()->delete(); 

            // Ab Flutter se aayi hui nayi list ko insert karein
            // Agar Flutter mein koi chapter delete kiya gaya hai, toh wo is loop mein nahi aayega
            foreach ($request->chapters as $chapterData) {
                $course->chapters()->create([
                    'chapter_no'   => $chapterData['chapter_no'],
                    'chapter_name' => $chapterData['chapter_name'],
                    'created_by'   => $request->staff_id,
                    'updated_by'   => $request->staff_id,
                    'session'      => getCurrentSession()
                ]);
            }

            return response()->json([
                'status' => 'SUCCESS',
                'message' => $course->wasRecentlyCreated ? 'Course created!' : 'Course updated & Chapters synced!'
            ], 200);
        });

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'ERROR',
            'message' => 'Failed: ' . $e->getMessage()
        ], 500);
    }
}
    
public function checkCourse(Request $request, $client) {
    // Database switch karein
    changeDB($client);

    // Purana logic: Model automatically counts append kar dega
    $course = ClassSubjectCourseDetail::with('chapters')
        ->where('session', getCurrentSession())
        ->where(function ($query) use ($request) {
            $query->where('class_slug', $request->class_slug)
                ->orWhereIn('class_slug', ['All', 'ALL', 'all']);
        })
        ->where(function ($query) use ($request) {
            $query->where('section', $request->section)
                ->orWhereIn('section', ['All', 'ALL', 'all']);
        })
        ->where(function ($query) use ($request) {
            $query->where('subject_slug', $request->subject_slug)
                ->orWhereIn('subject_slug', ['All', 'ALL', 'all']);
        })
        ->where(function ($query) use ($request) {
            $query->where('subject_part', $request->subject_part)
                ->orWhereIn('subject_part', ['All', 'ALL', 'all']);
        })
        ->where(function ($query) use ($request) {
            $query->where('medium', $request->medium)
                ->orWhereIn('medium', ['All', 'ALL', 'all']);
        })
        ->orderByRaw("
            CASE WHEN LOWER(class_slug) != 'all' THEN 1 ELSE 0 END +
            CASE WHEN LOWER(section) != 'all' THEN 1 ELSE 0 END +
            CASE WHEN LOWER(subject_slug) != 'all' THEN 1 ELSE 0 END +
            CASE WHEN LOWER(subject_part) != 'all' THEN 1 ELSE 0 END +
            CASE WHEN LOWER(medium) != 'all' THEN 1 ELSE 0 END
        DESC")
        ->first();

    if ($course) {
        // Response structure wahi rahega: status aur data
        return response()->json(['status' => 'FOUND', 'data' => $course]);
    }
    
    return response()->json(['status' => 'NOT_FOUND']);
}

public function getSyllabusList(Request $request, $client) {
     changeDB($client);
    $query = ClassSubjectCourseDetail::with('chapters')
        ->where('class_slug', $request->class_slug);
    
    if($request->section != "ALL") {
        $query->where('section', $request->section);
    }

    $query->where('session',  getCurrentSession());
    $data = $query->get();

    return response()->json(['status' => 'SUCCESS', 'data' => $data]);
}

public function storeExamSyllabus(Request $request, $client)
{
    changeDB($client);

    // Debugging ke liye aap niche wali line uncomment karke check kar sakte hain log mein
    // \Log::info($request->all()); 

    try {
        // 1. Delete existing to avoid duplicates
        ExamSyllabus::where([
            'exam_slug'    => $request->exam_slug,
            'class_slug'   => $request->class_slug,
            'subject_slug' => $request->subject_slug,
            'subject_part' => $request->subject_part,
            'section'      => $request->section ?? 'ALL',
            'session'      => getCurrentSession(),
        ])->delete();

        // 2. Create Main Entry
        $syllabus = ExamSyllabus::create([
            'staff_id'              => $request->staff_id,
            'exam_slug'             => $request->exam_slug,
            'class_slug'            => $request->class_slug,
            'section'               => $request->section ?? 'ALL',
            'stream'                => $request->stream ?? 'ALL',
            'side'                  => $request->side ?? 'ALL',
            'medium'                => $request->medium ?? 'ALL',
            'subject_slug'          => $request->subject_slug,
            'subject_part'          => $request->subject_part,
            'session'               => getCurrentSession(),
            'extra_syllabus_points' => $request->extra_syllabus_points,
        ]);

        // 3. Chapters Loop
        if ($request->has('chapters')) {
            foreach ($request->chapters as $ch) {
                // Create Chapter Entry
                ExamSyllabusChapter::create([
                    'exam_syllabus_id' => $syllabus->id,
                    'chapter_id'       => $ch['chapter_id'],
                    'description'      => $ch['description'] ?? '',
                    'session'          => getCurrentSession(),
                ]);

                // Update Dates in SubjectChapter table
                $startDate = null;
                $endDate = null;

                // Date conversion logic
                if (!empty($ch['planned_start_date'])) {
                    $startDate = \Carbon\Carbon::createFromFormat('d/m/Y', $ch['planned_start_date'])->format('Y-m-d');
                }
                if (!empty($ch['planned_end_date'])) {
                    $endDate = \Carbon\Carbon::createFromFormat('d/m/Y', $ch['planned_end_date'])->format('Y-m-d');
                }

                if ($startDate || $endDate) {
                    SubjectChapter::where('id', $ch['chapter_id'])->update([
                        'planned_start_date' => $startDate,
                        'planned_end_date'   => $endDate,
                    ]);
                }
            }
        }

        return response()->json(['status' => 'SUCCESS', 'message' => 'Saved successfully']);

    } catch (\Exception $e) {
        return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()], 500);
    }
}
    
    // public function getExamSyllabusList(Request $request, $client)
    // {
    //     changeDB($client);
    
    //     // Load chapters AND their actual details (names)
    //     $query = ExamSyllabus::with('chapters.chapterDetail');
    
    //     if ($request->has('class_slug')) $query->where('class_slug', $request->class_slug);
    //     if ($request->has('exam_slug')) $query->where('exam_slug', $request->exam_slug);
    //     if ($request->has('subject_slug')) $query->where('subject_slug', $request->subject_slug);
    //     if ($request->has('subject_part')) $query->where('subject_part', $request->subject_part);
    //     if ($request->has('section')) $query->where('section', $request->section);
    //     if ($request->has('medium')) $query->where('medium', $request->medium);
    //     if ($request->has('stream')) $query->where('stream', $request->stream);
    //     if ($request->has('side')) $query->where('side', $request->side);
        
    //     $query->where('session', getCurrentSession());
    //     $data = $query->get();
    
    //     return response()->json([
    //         'status' => $data->isEmpty() ? 'NOT_FOUND' : 'FOUND',
    //         'data' => $data
    //     ]);
    // }
    
public function getExamSyllabusList(Request $request, $client)
{
    changeDB($client);

    $query = ExamSyllabus::with(['chapters' => function($q) {
        $q->select('id', 'exam_syllabus_id', 'chapter_id', 'description');
    }, 
    'chapters.chapterDetail' => function($q) {
        $q->select('id', 'chapter_no', 'chapter_name', 'planned_start_date', 'planned_end_date');
    }]);

    // Filters
    if ($request->filled('class_slug')) $query->where('class_slug', $request->class_slug);
    if ($request->filled('exam_slug')) $query->where('exam_slug', $request->exam_slug);
    if ($request->filled('subject_slug')) $query->where('subject_slug', $request->subject_slug);
    if ($request->filled('subject_part')) $query->where('subject_part', $request->subject_part);
    if ($request->filled('section')) $query->where('section', $request->section);
    if ($request->filled('medium')) $query->where('medium', $request->medium);
    if ($request->filled('stream')) $query->where('stream', $request->stream);
    if ($request->filled('side')) $query->where('side', $request->side);
    
    $query->where('session', getCurrentSession());
    
    // Data ko Array mein convert kar lein taaki Model Casting error na de
    $data = $query->orderBy('created_at', 'desc')->get()->toArray();

    // Loop chala kar dates format karein
    foreach ($data as &$syllabus) {
        foreach ($syllabus['chapters'] as &$chapter) {
            if (isset($chapter['chapter_detail'])) {
                $detail = &$chapter['chapter_detail'];

                // Start Date Format
                if (!empty($detail['planned_start_date'])) {
                    $detail['planned_start_date'] = date('d/m/Y', strtotime($detail['planned_start_date']));
                }

                // End Date Format
                if (!empty($detail['planned_end_date'])) {
                    $detail['planned_end_date'] = date('d/m/Y', strtotime($detail['planned_end_date']));
                }
            }
        }
    }

    return response()->json([
        'status' => empty($data) ? 'NOT_FOUND' : 'FOUND',
        'count'  => count($data),
        'data'   => $data
    ]);
}
    
    public function viewExamSyllabus(Request $request, $client)
    {
        $classes  = SchoolClass::all();
        $session  = getCurrentSession();
        $sections      = config('constants.SECTIONS', []);
        $mediums       = config('constants.MEDIUM', []);
        $sides         = config('constants.SIDE', []);
        $streams       = config('constants.STREAM', []);
        $schoolclasses = SchoolClass::where('active_status','YES')->get();
        $examTypes     = getExamTypeOptions();
        return view('dashboard.school_management.course.view_exam_syllabus', compact(['client','classes','session','sections','sides','mediums','streams','examTypes']));
    }
    
public function updateChapterStatus(Request $request, $client)
{
    changeDB($client);
    // 1. Validation
    $request->validate([
        'chapter_id'     => 'required',
        'status'         => 'required|in:NOT_STARTED,IN_PROGRESS,COMPLETED,DELAYED',
        'completion'     => 'required|integer|min:0|max:100',
        'delayed_reason' => 'nullable|string',
        'copy_checked'   => 'required|in:YES,NO', // New Field Validation
        'updated_by'     => 'required'
    ]);

    try {
        $chapter = SubjectChapter::findOrFail($request->chapter_id);

        // 2. Logic: Status ke hisaab se Completion aur Date set karna
        $completionValue = $request->completion;
        $actualDate = $chapter->actual_completion_date;

        if ($request->status === 'COMPLETED') {
            $completionValue = 100; // Force 100% if completed
            $actualDate = Carbon::now()->format('Y-m-d');
        } elseif ($request->status === 'NOT_STARTED') {
            $completionValue = 0;
            $actualDate = null;
        } else {
            // In Progress ya Delayed ke liye date null (agar pehle se thi to reset)
            $actualDate = null;
        }

        // 3. Database Update
        $chapter->update([
            'status'                 => $request->status,
            'completion'             => $completionValue,
            'delayed_reason'         => $request->delayed_reason,
            'copy_checked'           => $request->copy_checked, // Saving Copy Status
            'actual_completion_date' => $actualDate,
            'updated_by'             => $request->updated_by,
        ]);

        return response()->json([
            'status'  => 'SUCCESS',
            'message' => 'Chapter progress and copy status updated successfully',
            'data'    => $chapter
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'ERROR',
            'message' => $e->getMessage()
        ], 500);
    }
}


// public function getStudentsForCopyCheck(Request $request, $client)
//     {
//         changeDB($client);
//         // 1. Validation
//         $request->validate([
//             'class_slug' => 'required',
//             'section'    => 'required',
//             'chapter_id' => 'required', // Chapter ID zaroori hai status check karne ke liye
//         ]);

//         // 2. Query Building
//         $query = Student::query();

//         // Mandatory Filters
//         $query->where('class', $request->class_slug)
//               ->where('section', $request->section);

//         // Optional Filters (Agar "ALL" nahi hai toh apply karein)
//         if ($request->has('stream') && $request->stream != 'ALL') {
//             $query->where('stream', $request->stream);
//         }
//         if ($request->has('side') && $request->side != 'ALL') {
//             $query->where('side', $request->side);
//         }
//         if ($request->has('medium') && $request->medium != 'ALL') {
//             $query->where('medium', $request->medium);
//         }

//         // Active students only
//         $query->where('active_status', 1);

//         // 3. Fetch Students
//         $students = $query->select('id', 'roll_no', 'student_full_name', 'first_name', 'last_name','pic')
//                           ->orderBy('student_full_name', 'asc')
//                           ->get();

//         // 4. Mapping Copy Status (Optional Logic)
//         // Agar aapne student_copy_submissions table banayi hai toh yahan join kar sakte hain
//         $students->map(function($student) use ($request) {
//             // Filhal default status 'NO' bhej rahe hain
//             // Aap yahan DB check laga sakte hain: 
//             // $status = DB::table('student_copy_status')->where('student_id', $student->id)->where('chapter_id', $request->chapter_id)->first();
//             $student->copy_status = "NO"; 
//             return $student;
//         });

//         return response()->json([
//             'status' => 'SUCCESS',
//             'count'  => $students->count(),
//             'data'   => $students
//         ], 200);
//     }
    
    
    public function saveBulkStudentCopyStatus(Request $request, $client)
{
    
    changeDB($client);
    $validator = Validator::make($request->all(), [
        'chapter_id' => 'required|integer',
        'updated_by' => 'required',
        'students'   => 'required|array', // Array of students
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 400);
    }

    try {
        DB::beginTransaction(); // Transaction start karein taaki data safe rahe

        foreach ($request->students as $studentData) {
            StudentCopyCheck::updateOrCreate(
                [
                    'student_id' => $studentData['student_id'],
                    'chapter_id' => $request->chapter_id,
                ],
                [
                    'roll_no'         => $studentData['roll_no'],
                    'copy_status'     => $studentData['copy_status'],
                    'writing_rating'  => $studentData['writing_rating'] ?? 0,
                    'grammar_rating'  => $studentData['grammar_rating'] ?? 0,
                    'neatness_rating' => $studentData['neatness_rating'] ?? 0,
                    'updated_by'      => $request->updated_by,
                ]
            );
        }

        DB::commit();
        return response()->json(['status' => 'SUCCESS', 'message' => 'All students saved successfully!']);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['status' => 'ERROR', 'message' => $e.getMessage()], 500);
    }
}

public function getStudentsForCopyCheck(Request $request, $client)
{
    changeDB($client);
    
    $chapter_id = $request->chapter_id;
    $class_slug = $request->class_slug;
    $section    = $request->section;

      // Fetch students and JOIN with the copy checks table for the specific chapter
    $students = DB::table('students')
        ->leftJoin('student_copy_checks', function($join) use ($chapter_id) {
            $join->on('students.id', '=', 'student_copy_checks.student_id')
                 ->where('student_copy_checks.chapter_id', '=', $chapter_id);
        })
        ->where('students.class', $class_slug)
        ->where('students.section', $section)
        ->whereNull('students.deleted_at') // Yeh line deleted students ko filter kar degi
        ->select(
            'students.id', 
            'students.student_full_name', 
            'students.roll_no', 
            'students.pic',
            'student_copy_checks.copy_status',
            'student_copy_checks.writing_rating',
            'student_copy_checks.grammar_rating',
            'student_copy_checks.neatness_rating'
        )
        ->orderBy('students.student_full_name', 'asc') // A to Z order ke liye
        ->get();

    return response()->json([
        'status' => 'SUCCESS',
        'data' => $students
    ]);
}

}