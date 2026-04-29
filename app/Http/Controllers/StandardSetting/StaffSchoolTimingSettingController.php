<?php

namespace App\Http\Controllers\StandardSetting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use App\Models\FeeType;
use App\Models\Feessetup;
use App\Models\StaffSchoolTimingSetting;
use App\Models\Staff;


class StaffSchoolTimingSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    public function staffSchoolTimingSetting($client)
    {
        $sessions                           = config('constants.SESSIONS', []);
        $seasons                            = config('constants.SEASON', []);
        $staffSchoolTimingSettings          = StaffSchoolTimingSetting::all();
    //    $selectedStaffSchoolTimingSetting   = null;
        return view('dashboard.standard_setting.staff_school_timing_setting', compact(['client','sessions','seasons','staffSchoolTimingSettings']));
    }

    public function updateOrCreateStaffSchoolTimingSetting(Request $request, $client)
   {
            $data           = $request->all();
            $data['add_by'] = auth()->user()->id;
            $result         = StaffSchoolTimingSetting::updateOrCreate(
                                    ['session' => $data['session'], 'start_date' => $data['start_date'],'end_date' => $data['end_date']],
                                    $data  // The data you want to update or insert
                                );

                        // Check if the record was created or updated
            $message = ($result->wasRecentlyCreated) ? 'Record created successfully' : 'Record updated successfully';

            // Redirect back with a message
            return redirect()->back()->with('message', $message);

   }

   public function searchStaffSchoolTimingSetting($client,$id)
   {
    // Search for the staff school timing setting record by ID
    $selectedStaffSchoolTimingSetting = StaffSchoolTimingSetting::find($id);

     // Redirect to a page with the parameter using the 'with' method
     return redirect()->route('staff_school_timing_setting',['client' => $client])->with(['selectedStaffSchoolTimingSetting'=>$selectedStaffSchoolTimingSetting]);

        // Redirect back with message and additional parameter
       // return redirect()->back()->with(['selectedStaffSchoolTimingSetting' => $selectedStaffSchoolTimingSetting]);
    
   }
   
    public function storeSchoolTiming(Request $request, $client)
    {
        changeDB($client);
        $request->validate([
            'session' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);
    
        // Check for overlapping dates in the same session
        $overlap = StaffSchoolTimingSetting::isOverlapping(
            $request->session, 
            $request->start_date, 
            $request->end_date
        );
    
        if ($overlap) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'This date range overlaps with an existing timing setting for this session.'
            ], 422);
        }
    
        $staff = Staff::where("staff_id",$request->add_by)->first();
  
        // If no overlap, create the record
        StaffSchoolTimingSetting::create([
            'session' => $request->session,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'relief_time' => $request->relief_time ?? 0,
            'add_by' => $staff->id,
        ]);
    
        return response()->json(['status' => 'SUCCESS', 'message' => 'Timing saved successfully!']);
    }
    
    
   public function fetchSchoolTiming(Request $request, $client)
{
    changeDB($client);
    try {
        // start_date ke hisaab se descending order (desc) set kiya gaya hai
        $timings = StaffSchoolTimingSetting::where("session", getCurrentSession())
            ->orderBy('start_date', 'desc') 
            ->get();

        // Agar data nahi hai, toh bhi success response bhejein
        if ($timings->isEmpty()) {
            return response()->json([
                'status' => 'SUCCESS',
                'message' => 'No school timing records found.',
                'data' => [] 
            ], 200);
        }

        // Agar data hai, toh use response mein bhejein
        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'School timings fetched successfully.',
            'data' => $timings
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'ERROR',
            'message' => 'An error occurred while fetching data.',
            'error_details' => $e->getMessage() 
        ], 500);
    }
}

public function deleteSchoolTiming(Request $request, $client, $id)
{
    changeDB($client);
    try {
        $timing = StaffSchoolTimingSetting::find($id);

        if (!$timing) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'Record not found.'
            ], 404);
        }

        $timing->delete();

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'School timing deleted successfully.'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'ERROR',
            'message' => 'An error occurred while deleting.',
            'error_details' => $e->getMessage()
        ], 500);
    }
}

}
