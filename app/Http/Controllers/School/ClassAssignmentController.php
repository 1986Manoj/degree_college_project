<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Models\ClassAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File; // Ensure this is imported
use App\Models\SchoolClass;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ClassAssignmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    // public function viewClassTeacherAssignments()
    // {
    //     $assignments = ClassAssignment::with('teacher')->get();
    //     return view('assignments.index', compact('assignments'));
    // }

    public function assignClassTeacher(Request $request, $client)
    {
        $teachers = Staff::all();
        $classes = SchoolClass::all();
        $sections = ['A', 'B', 'C', 'D', 'E'];
        $mediums = config('constants.MEDIUM');
        $streams = config('constants.STREAM');
        $classTeachers = ClassAssignment::with(['teacher', 'schoolClass'])->get();
        return view('dashboard.staff.assignClassTeacher', compact('teachers', 'classes', 'sections', 'mediums', 'client', 'classTeachers','streams'));
    }

    public function storeAssignClassTeacher(Request $request)
    {
        $validated = $request->validate([
            'staff_id'   => 'required|exists:staff,staff_id',
            'class_name' => 'required',
            'section'    => 'required',
            'medium'     => 'required',
            'stream'     => 'required',
        ]);

        // Check for duplicate assignment
        $exists = ClassAssignment::where('class_name', $validated['class_name'])
            ->where('section', $validated['section'])
            ->where('medium', $validated['medium'])
            ->where('stream', $validated['stream'])
            ->exists();

        if ($exists) {
            return response()->json([
                'status'  => false,
                'message' => 'This class, section, stream and medium already has an assigned teacher.'
            ], 422);
        }
        //dd($validated);
        $assignment = ClassAssignment::create($validated)->load(['teacher', 'schoolClass']);

        if ($request->ajax()) {
            return response()->json([
                'status'  => true,
                'message' => 'Class teacher assigned successfully.',
                'data'    => [
                    'teacher_name' => $assignment->teacher->full_name ?? 'N/A',
                    'class_name'   => $assignment->schoolClass->class_name ?? $assignment->class_name,
                    'section'      => $assignment->section,
                    'medium'       => $assignment->medium,
                    'stream'       => $assignment->stream
                    
                ]
            ], 200);
        }

        return redirect()
            ->route('assignments.viewAssignments')
            ->with('success', 'Class teacher assigned successfully.');
    }
    
    public function deleteClassTeacher(Request $request, $client)
    {
        $id = $request->query('id');

        $assignment = ClassAssignment::findOrFail($id);
        $assignment->deleted_by = Auth::id(); // Track user
        $assignment->save();
        $assignment->delete(); // This will set `deleted_at`

        return response()->json([
            'status' => true,
            'message' => 'Assignment soft deleted successfully.'
        ]);
    }

}
