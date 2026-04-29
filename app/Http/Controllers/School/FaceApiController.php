<?php
namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StaffFaceData;
use App\Models\Attendance; // Attendance table pehle wali hi rahegi
use Carbon\Carbon;

class FaceApiController extends Controller
{
    // // 1. Register: Flutter se 5 photos ka average yahan aayega
    // public function registerStaffFace(Request $request, $client)
    // {
    //     changeDB($client);
    //     $request->validate([
    //         'staff_id' => 'required|unique:staff_face_data',
    //         'name' => 'required',
    //         'face_embedding' => 'required|array'
    //     ]);

    //     StaffFaceData::create($request->all());
    //     return response()->json(['status' => 'success', 'message' => 'Staff Registered']);
    // }
    
    public function registerStaffFace(Request $request, $client)
    {
        changeDB($client);
    
        $request->validate([
            'staff_id' => 'required', // Unique validation hata di hai kyunki hum update bhi kar rahe hain
            'name' => 'required',
            'face_embedding' => 'required|array'
        ]);
    
        // updateOrCreate( [kiske base pe dhundna hai], [kya update/create karna hai] )
        StaffFaceData::updateOrCreate(
            ['staff_id' => $request->staff_id], // Check if this staff_id exists
            [
                'name' => $request->name,
                'face_embedding' => $request->face_embedding // Embedded data update ho jayega
            ]
        );
    
        return response()->json([
            'status' => 'success', 
            'message' => 'Staff Face Data Sync Successfully'
        ]);
    }

    // 2. Fetch: Attendance screen ke liye saara data mobile pe bhejna
    public function getAllStaffFace($client)
    {
        changeDB($client);
        return response()->json(StaffFaceData::all(['staff_id', 'name', 'face_embedding']));
    }

    // 3. Mark Attendance: Jab mobile match kar le tab ye call hoga
    public function markAttendance(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff_face_data,staff_id',
            'name' => 'required'
        ]);

        // Check if already marked today
        $exists = Attendance::where('staff_id', $request->staff_id)
                            ->whereDate('check_in', Carbon::today())
                            ->exists();

        if($exists) return response()->json(['status' => 'error', 'message' => 'Already Marked']);

        Attendance::create([
            'staff_id' => $request->staff_id,
            'name' => $request->name,
            'check_in' => Carbon::now(),
            'status' => 'Present'
        ]);

        return response()->json(['status' => 'success', 'message' => 'Attendance Recorded']);
    }
}

?>