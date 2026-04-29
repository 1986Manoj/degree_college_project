<?php

namespace App\Http\Controllers\Exam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Validator;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;

class PromoteStudentController extends Controller
{
    // public function __construct()
    // {

    //     $this->middleware('guest')->except('logout');
    // }

    public function promoteStudent($client, Request $request)
    {

        $schoolclasses = SchoolClass::all();
        return view('dashboard.exam.promote_student', compact(['client', 'schoolclasses']));

    }

    public function promoteStudents(Request $request, $client)
    {
        changeDB($client); // Switch to client's database

        $request->validate([
            'roll_nos' => 'required|array',
            'current_session' => 'required|string',
            'current_class' => 'required|string',
            'current_section' => 'required|string',
            'promoted_session' => 'required|string',
            'promoted_class' => 'required|string',
            'promoted_section' => 'required|string',
        ]);

        try {
            \DB::beginTransaction();

            foreach ($request->roll_nos as $rollNo) {
                // Find student by roll number
                $student = Student::where('roll_no', $rollNo)->first();

                if ($student) {
                    // 1. Purane session ka data student_sessions table mein save karein
                    \App\Models\StudentSession::updateOrCreate(
                        [
                            'roll_no' => $student->roll_no,
                            'session' => $request->current_session,
                        ],
                        [
                            'class_roll_no' => $student->class_roll_no ?? '',
                            'student_full_name' => $student->student_full_name,
                            'class' => $student->class,
                            'section' => $student->section,
                            'medium' => $student->medium ?? '',
                            'stream' => $student->stream ?? '',
                            'side' => $student->side ?? '',
                            'promotion_status' => 'promoted',
                            'promotion_date' => now(),
                            'total_balance_fees' => $student->curr_session_due_fees ?? 0.00,
                            'total_balance_transport_fees' => $student->curr_session_transport_due_fees ?? 0.00,
                        ]
                    );

                    // 2. Student record ko naye session aur class ke liye update karein
                    $updateData = [
                        'session' => $request->promoted_session,
                        'class' => $request->promoted_class,
                        'section' => $request->promoted_section,
                        'is_pramoted' => TRUE,
                        'pramoted_date' => now(),
                        'pramoted_by' => Auth::user()->id,
                        'pramoted_from_class' => $request->current_class,
                        'pramoted_to_class' => $request->promoted_class,
                        'pramoted_from_section' => $request->current_section,
                        'pramoted_to_section' => $request->promoted_section,
                    ];

                    if ($request->filled('promoted_medium') && $request->promoted_medium !== 'ALL') {
                        $updateData['medium'] = $request->promoted_medium;
                    }
                    if ($request->filled('promoted_stream') && $request->promoted_stream !== 'ALL') {
                        $updateData['stream'] = $request->promoted_stream;
                    }
                    if ($request->filled('promoted_side') && $request->promoted_side !== 'ALL') {
                        $updateData['side'] = $request->promoted_side;
                    }

                    // Auto-assign subjects_group based on ClassSubjectAllocation
                    $promoted_medium_val = $updateData['medium'] ?? ($student->medium ?? 'ALL');
                    $promoted_stream_val = $updateData['stream'] ?? ($student->stream ?? 'ALL');
                    $promoted_side_val = $updateData['side'] ?? ($student->side ?? 'ALL');

                    $allocatedSubjects = \App\Models\ClassSubjectAllocation::where('class_slug', $request->promoted_class)
                        ->where(function ($q) use ($promoted_medium_val) {
                            $q->where('medium', $promoted_medium_val)->orWhere('medium', 'ALL')->orWhereNull('medium');
                        })
                        ->where(function ($q) use ($promoted_stream_val) {
                            $q->where('stream', $promoted_stream_val)->orWhere('stream', 'ALL')->orWhereNull('stream');
                        })
                        ->where(function ($q) use ($promoted_side_val) {
                            $q->where('side', $promoted_side_val)->orWhere('side', 'ALL')->orWhereNull('side');
                        })
                        ->pluck('subject_slug')
                        ->toArray();

                    if (!empty($allocatedSubjects)) {
                        // Cast explicitly inside the model may or may not exist, but json_encode works for string columns storing JSON arrays
                        $updateData['subjects_group'] = json_encode(array_values(array_unique($allocatedSubjects)));
                    } else {
                        $updateData['subjects_group'] = null; // ya [] karke encode kar sakte hain
                    }

                    $student->update($updateData);
                }
            }

            \DB::commit();
            return response()->json(['message' => 'Students promoted successfully!'], 200);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['error' => 'Failed to promote students.', 'message' => $e->getMessage()], 500);
        }
    }

}
