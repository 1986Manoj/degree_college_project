<?php

namespace App\Http\Controllers\StandardSetting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\ClassSubject; // Pivot Model
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * 1. Subject Master Panel
     * Display all subjects and class allotment view
     */
    public function subjectPanel($client)
    {
        $subjects = Subject::orderBy('id', 'desc')->get();
        $schoolclasses = SchoolClass::all();

        return view('dashboard.standard_setting.subject_panel', compact([
            'client',
            'subjects',
            'schoolclasses'
        ]));
    }

    /**
     * 2. Add or Update Subject in Master Table
     */
    public function addSubject($client, Request $request)
    {
        $request->validate([
            'subject_name' => 'required|string|max:255',
            'subject_code' => 'required|string|unique:subjects,subject_code,' . $request->id,
            'stream'       => 'required',
            'subject_type' => 'required',
            'has_practical'=> 'required|boolean',
        ]);

        $data = $request->only([
            'subject_name',
            'subject_code',
            'stream',
            'subject_type',
            'has_practical',
            'credit_hours'
        ]);

        if ($request->filled('id')) {
            Subject::find($request->id)->update($data);
            $message = 'Subject updated successfully';
        } else {
            Subject::create($data);
            $message = 'New Subject created in Master Table';
        }

        return redirect()->back()->with('message', $message);
    }

    /**
     * 3. Drag-Drop Allotment Panel View
     */
    public function classsubjectAllotmentPanel($client)
    {
        $subjects = Subject::orderBy('subject_name', 'asc')->get();
        $schoolclasses = SchoolClass::orderBy('class_name', 'asc')->get();

        return view('dashboard.standard_setting.add_subjetc_in_class', compact([
            'client', 'subjects', 'schoolclasses'
        ]));
    }

    /**
     * 4. Store/Update Allotment Logic (ID Based)
     * Deletes old records for selected classes and inserts new ones
     */
    public function storeClassSubjectAllocation(Request $request, $client)
    {
        $request->validate([
            'classes' => 'required|array',
            'subjects' => 'required|array',
        ]);

        try {
            $classIds = $request->input('classes');
            $subjectCodes = $request->input('subjects');

            DB::beginTransaction();

            foreach ($classIds as $classId) {
                // Pehle purani allocation clear karein (Delete-then-Insert logic)
                DB::table('class_subjects')->where('class_id', $classId)->delete();

                foreach ($subjectCodes as $code) {
                    $subject = Subject::where('subject_code', $code)->first();

                    if ($subject) {
                        DB::table('class_subjects')->insert([
                            'class_id'   => $classId,
                            'subject_id' => $subject->id,
                            'stream'     => $subject->stream, // Master se auto-sync
                            'is_active'  => 'YES',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Subjects allotted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            \Log::error("Allotment Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    /**
     * 5. API: Get All Classes that have subjects allotted (History Sidebar)
     */
    public function getAllocatedClasses(Request $request, $client)
    {
        $history = DB::table('class_subjects')
            ->join('school_classes', 'class_subjects.class_id', '=', 'school_classes.id')
            ->select('school_classes.id as class_id', 'school_classes.class_name')
            ->distinct()
            ->get();

        return response()->json($history);
    }

    /**
     * 6. API: Get Subjects for a specific class (Patching Data)
     */
    public function getClassAllocationDetails(Request $request, $client)
    {
        $classId = $request->input('class_id');

        // Eager load 'subject' relation from ClassSubject model
        $data = ClassSubject::with('subject')
            ->where('class_id', $classId)
            ->get();

        $grouped = [];
        if ($data->count() > 0) {
            $grouped['allotted']['group_name'] = 'Selected Subjects';
            foreach ($data as $row) {
                if($row->subject) {
                    $grouped['allotted']['subjects'][] = [
                        'subject_slug' => $row->subject->subject_code,
                        'subject_name' => $row->subject->subject_name,
                        'stream'       => $row->subject->stream
                    ];
                }
            }
        }

        return response()->json($grouped);
    }

    /**
     * 7. Other Utility Methods
     */
    public function searchSubject($client, $id)
    {
        $subject = Subject::find($id);
        return redirect()->route('subject_panel', ['client' => $client])->with(['selectedSubject' => $subject]);
    }

    public function deleteSubject($client, $id)
    {
        Subject::destroy($id);
        return redirect()->back()->with('message', 'Record deleted successfully');
    }
}
