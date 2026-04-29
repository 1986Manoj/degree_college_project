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
use App\Models\SchoolAcademicCalendar;
use App\Models\SchoolCalendar;

use Carbon\Carbon;
class SchoolAcademicCalendarSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    public function schoolAcademicCalendar($client)
    {
        $sessions             = config('constants.SESSIONS', []);
        $seasons              = config('constants.SEASON', []);
        $validfors            = config('constants.VALID_FOR', []);
        $yesno                = config('constants.YES_NO_OPTION', []);
        $holidays_types       = config('constants.HOLIDAYS_TYPE', []);
        $events_types         = config('constants.EVENTS_TYPE', []);
        $schoolclasses        = SchoolClass::all();
         $records              = SchoolAcademicCalendar::all();
        $allDates = [];

        foreach ($records as $record) {
            $startDate = Carbon::parse($record->start_date);
            $endDate = Carbon::parse($record->end_date);
            $currentDate = $startDate->copy();

            while ($currentDate->lt($endDate)) {
                $allDates[$currentDate->format('Y-m-d')] =$record->title;
                $currentDate->addDay();
            }
        }

        return view('dashboard.standard_setting.school_academic_calendar', compact(['client','sessions','seasons','validfors','yesno','schoolclasses','holidays_types','events_types','allDates']));

    }

    public function addEventInAcademicCalendar($client, Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'pic'                        => 'nullable|max:2048',
                'session'                    => 'required|string|max:255',
                'season'                     => 'required|string|max:255',
                'title'                      => 'required|string|max:255',
                'description'                => 'required|string|max:255',
                'start_date'                 => 'required|string|max:255',
                'end_date'                   => 'required|string|max:255',
                'total_days'                 => 'required|string|max:255',
                'holiday'                    => 'required|string|max:255',
                'valid_for'                  => 'required|string|max:255',
                // 'school_class_ids'           => 'required|string|max:255',
                // 'holiday_type'               => 'required|string|max:255',
                // 'event_type'                 => 'required|string|max:255',
                'session'                    => 'required|string|max:255'
            ]);
            if ($validator->fails()) {
               dd($validator->errors());
              return redirect()->back()->withErrors($validator)->withInput($request->all());
            }

            $data = $validator->validated();
            $picName = null;
            if ($request->hasFile('pic')) {
                $pic = $request->file('pic');
                $picName =    $client.'_'.$data['start_date'] . '.' . $pic->getClientOriginalExtension();
                $path = $pic->move(public_path('eventpic'), $picName);
                // Save the logo path in the data array
                $data['pic'] = $picName;
            } else {
                $data['pic'] = null;
            }
            $school_class_ids                 = $request->input('school_class_ids', []);
            // Convert the array to a comma-separated string
            $schoolClassIds                   = implode(',', $school_class_ids);
            $data['school_class_ids']         = $schoolClassIds;
            $data['add_by']                   = auth()->user()->id;
            SchoolAcademicCalendar::create($data);

            $redirectTo = route('school_academic_calendar', ['client' => getCurrentClientName($request->path())]);
            return redirect($redirectTo)->with('success', 'Student created successfully');
        } catch (\Exception $e) {
            dd($e->getMessage());
            // Handle any other exceptions
            return redirect()->back()->with('error', 'Error creating student: ' . $e->getMessage())->withInput($request->all());
        }
    }
    
     // 1. STORE METHOD
    public function storeHoliday(Request $request, $client)
    {
        changeDB($client); // Aapka custom function DB switch karne ke liye

        try {
            $holiday = SchoolCalendar::create([
                'session'      => $request->session,
                'title'        => $request->title,
                'holiday_for'  => $request->holiday_for,
                'class_slugs'  => $request->class_slugs, // Flutter se array aayega
                'start_date'   => $request->start_date,
                'end_date'     => $request->end_date,
                'description'  => $request->description,
                'add_by'       => $request->add_by,
            ]);

            return response()->json([
                'status'  => 'SUCCESS',
                'message' => 'Event added to calendar successfully',
                'data'    => $holiday
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'ERROR',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // 2. FETCH METHOD
    public function fetchHolidays($client)
    {
        changeDB($client);

        try {
            // Latest events pehle dikhane ke liye
            $data = SchoolCalendar::orderBy('start_date', 'asc')->get();

            return response()->json([
                'status' => 'SUCCESS',
                'data'   => $data
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'ERROR',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
   public function deleteHoliday($client, $id)
{
    changeDB($client); // Aapka custom function DB switch karne ke liye

    try {
        // 1. Record ko find karein
        $holiday = SchoolCalendar::find($id);

        if ($holiday) {
            // 2. Method call karne ke liye -> use karein (dot . nahi)
            $holiday->delete(); 

            return response()->json([
                'status'  => 'SUCCESS',
                'message' => 'Event deleted successfully'
            ], 200);
        }

        return response()->json([
            'status'  => 'ERROR',
            'message' => 'Event not found'
        ], 404);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'ERROR',
            'message' => $e->getMessage()
        ], 500);
    }
}
}
