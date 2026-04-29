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
use App\Models\StaffLeaveSetting;

class StaffLeaveSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    public function staffLeaveSetting($client)
    {
        $sessions          = config('constants.SESSIONS', []);
        $staffLeaveSetting = StaffLeaveSetting::where('session', getCurrentSession())->first();
        return view('dashboard.standard_setting.staff_leave_setting', compact(['client','sessions','staffLeaveSetting']));
    }

    public function addStaffLeaveSetting(Request $request, $client)
    {
        $data     = $request->all();
        $sessions = config('constants.SESSIONS', []);

        // Get the current session
        $currentSession = getCurrentSession();
    
        // Check if a StaffLeaveSetting record exists for the current session
        $staffLeaveSetting = StaffLeaveSetting::where('session', $currentSession)->first();
    
        // If a record exists, update it; otherwise, create a new record
        if ($staffLeaveSetting) {
            // Update the existing record
            $staffLeaveSetting->update([
                'session'                            => $data ['session'],
                'allowed_full_day_per_month_leave'   => $data ['allowed_full_day_per_month_leave'],
                'allowed_half_day_per_month_leave'   => $data ['allowed_half_day_per_month_leave'],
                'allowed_considerable_leave'         => $data ['allowed_considerable_leave'],
                'add_by'                             => auth()->user()->id,
            ]);
        } else {
            // Create a new record
            StaffLeaveSetting::create([
                'session'                            => $data ['session'],
                'allowed_full_day_per_month_leave'   => $data ['allowed_full_day_per_month_leave'],
                'allowed_half_day_per_month_leave'   => $data ['allowed_half_day_per_month_leave'],
                'allowed_considerable_leave'         => $data ['allowed_considerable_leave'],
                'add_by'                             => auth()->user()->id,
            ]);
        }   
        return redirect()->back(); 
        //return view('dashboard.standard_setting.staff_leave_setting', compact(['client','sessions','staffLeaveSetting']));
    }
}
