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
use App\Models\Course;

class FeesSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    //
    public function feesSetting($client)
    {
        $schoolclasses = SchoolClass::all();
        $feestypes     = FeeType::all();
        $sessions      = config('constants.SESSIONS', []);
        $mediums       = config('constants.MEDIUM', []);
        $sides         = config('constants.SIDE', []);
        $courses       = Course::where('active_status','ACTIVE')->get();

        // Fetch records in descending order by ID
        $feesSetups    = Feessetup::orderBy('id', 'desc')->get();

        return view('dashboard.standard_setting.fees_structure', compact(['client', 'schoolclasses', 'sessions', 'mediums', 'sides', 'feestypes','feesSetups','courses']));
    }

    public function store(Request $request)
    {
      try {

          // Automatically set other fees to general_fees if not provided
          $request->merge([
              'staff_fees'    => $request->staff_fees ?? $request->general_fees,
              'phy_hand_fees' => $request->phy_hand_fees ?? $request->general_fees,
              'sibling_fees'  => $request->sibling_fees ?? $request->general_fees,
          ]);

          // Validate the form data

            $validator = Validator::make($request->all(), [
                'course_id'              => 'required|string|max:255',
                'year'                   => 'required|numeric',
                'medium'                 => 'required|string|max:255',
                'fees_name'              => 'required|string|max:255',
                'general_fees'           => 'required|numeric',
                'session'                => 'required|string|max:255',
                'session'                => 'required|string|max:255',
                'description'            => 'nullable|string|max:255',
                'active_status'          => 'required|string|max:255',
                'slug'                   => 'nullable|string|max:255',
                'fees_type'              => 'required|string|max:255',
                'show_on_receipt'        => 'required|string',
                'student_type'           => 'required|string',
            ]);
            if ($validator->fails()) {
                dd($validator->errors());
            }

            $data = $validator->validated();

            $slug = null;
            if(!isset($data['slug']))
            {
               $slug         = generateSlug($data['fees_name'].' '.$data['session'].' '.$data['course_id'].' '.$data['year']);
            }
            else
            {
               $slug = $data['slug'];
            }



            // Check if a previous record exists
            $previousRecord = Feessetup::where([
                'slug'            => $data['slug'],
                'session'         => $data['session']
            ])->first();

            $data['updated_by']   = auth()->user()->id;
            if ($previousRecord) {
                // Record already exists, update it
                $previousRecord->update($data);
                $recordSaved = true;
            } else {
                // Create a new instance of the Feessetup model and save it to the database
                $data['slug'] = $slug ;
                $data['course'] = Course::where('id', $data['course_id'])->first()->course_name;
                Feessetup::create($data);
                $recordSaved  = true;
            }
            // Fetch all records
            $feesSetups    = Feessetup::all();
            $redirectTo = route(
                'fees_setting',
                [
                    'client'             => getCurrentClientName($request->path()),
                    'feestypes'          => FeeType::all(),
                    'sessions'           => config('constants.SESSIONS', []),
                    'mediums'            => config('constants.MEDIUM', []),
                    'selected_session'   => $data['session'],
                    'msg'                => $recordSaved ? 'ADD' : 'FAIL',
                    'feesSetups'         => $feesSetups,
                    'courses'            => Course::where('active_status','ACTIVE')->get()
                ]

            );
            // Flash success message to the session
            session()->flash('success', 'Fees Setting is saved.');
            // You can customize the redirect after registration
            return redirect($redirectTo);
            // return redirect()->route('admin.add-school')
            //     ->with('success', 'School created successfully');
        } catch (\Exception $e) {
                    // Check for integrity constraint violation error
                    dd($e->getMessage());
                if ($e->getCode() === '23000') {
                    // Duplicate entry error handling
                    return redirect()->back()->with('error', 'The record already exists.');
                }

                // Other database error handling
                return redirect()->back()->with('error', 'An unexpected error occurred. Please try again later.');

        }
    }



   public function editFeesSetup($client, $slug)
    {
        // Assuming $client is needed in your logic
        // Here you can fetch the record with the provided slug
        $feesSetup = Feessetup::where('slug', $slug)->firstOrFail();
        return redirect()->route('fees_setting',['client' => $client])->with(
            [
                'selectedFeesSetup' => $feesSetup
            ]);
        // Pass the $feesSetup data to your view for editing
        // return view('fees_setup.edit', compact('feesSetup'));
    }

}
