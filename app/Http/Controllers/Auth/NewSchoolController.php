<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

class NewSchoolController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    //
    public function addNewSchool($client)
    {
        $schools = School::all();
        $classes = SchoolClass::all();
        $school  = null;
        return view('dashboard.add_new_school', compact(['client', 'schools', 'classes']));
    }

    public function store(Request $request)
    {

        try {
            // Validate the form data

            $validator = Validator::make($request->all(), [
                'logo' => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'school_name' => 'required|string|max:255',
                'short_name' => 'required|string|max:255',
                'address' => 'required|string|max:255',
                'registration_no' => 'required|string|max:255',
                'city' => 'required|string|max:255',
                'state' => 'required|string|max:255',
                'zip' => 'nullable|string|max:10',
                'email' => 'required|email|max:255',
                'mobile_no' => 'required|string|max:15',
                'fax_no' => 'nullable|string|max:15',
                'school_class_limit' => 'nullable|string',
                'student_module' => 'required|in:YES,NO',
                'staff_module' => 'required|in:YES,NO',
                'fees_module' => 'required|in:YES,NO',
                'inventory_module' => 'required|in:YES,NO',
                'transport_module' => 'required|in:YES,NO',
                'attendance_module' => 'required|in:YES,NO',
                'exam_module' => 'required|in:YES,NO',
                'hostel_module' => 'required|in:YES,NO',
                'library_module' => 'required|in:YES,NO',
                'contact1_name' => 'required|string|max:255',
                'contact2_name' => 'nullable|string|max:255',
                'contact1_job_title' => 'required|string|max:255',
                'contact2_job_title' => 'nullable|string|max:255',
                'contact1_phone' => 'required|string|regex:/^[0-9]{10}$/',
                'contact2_phone' => 'nullable|string|max:20',
                'contact1_email' => 'required|email|max:255',
                'contact2_email' => 'nullable|email|max:255',
                'primary_school_name' => 'nullable|string|max:255',
                'primary_classes' => 'nullable|array',
                'primary_school_short_name' => 'nullable|string|max:255',
                'senior_school_name' => 'nullable|string|max:255',
                'senior_classes' => 'nullable|array',
                'senior_school_short_name' => 'nullable|string|max:255',
                'is_school_have_primary_senior_names'=> 'required|string|max:255',
            ]);
            // if ($validator->fails()) {
            //     dd($validator->errors());
            // }
            // Assuming School model has 'create' method for mass assignment
            // Add additional data to the $data array
            $data = $validator->validated();

            $slug = convertToUpperCaseWithUnderscores($request['school_name']);

            $schoolObj = isSchoolExist($data['registration_no']);

            if (!$schoolObj) {
                // Generate a random 9-digit password for contact1
                $randomPassword = "12345"; //substr($data['contact1_phone'], 0, 5).substr($data['registration_no'], 0, 3);
                $data['contact1_password'] =  Hash::make($randomPassword);
                $data['slug'] = $slug;
                $data['school_status'] = 'ACTIVE';
            }

            if (isset($data['primary_classes'])) {
                $data['primary_classes'] = json_encode($data['primary_classes']);
            } else {
                $data['primary_classes'] = null;
            }

            if (isset($data['senior_classes'])) {
                $data['senior_classes'] = json_encode($data['senior_classes']);
            } else {
                $data['senior_classes'] = null;
            }

            School::updateOrCreate(['registration_no' => $data['registration_no'],], $data);
            $school = null;
            // Redirect with success message
            $schools = School::all();
            $school = new School();
            // Redirect with success message
            $redirectTo = route('add_new_school', ['client' => getCurrentClientName($request->path()), 'schools' => $schools , 'school'=>$school]);
            return redirect($redirectTo);
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    public function show($client, School $school)
    {
        // $school is automatically resolved by Laravel using the route parameter
        $schools = School::all();
        $classes = SchoolClass::all();
        //    $redirectTo = route('add_new_school', ['client' => getCurrentClientName($request->path()),'schools'=>$schools]);
        return view('dashboard.add_new_school', compact(['schools', 'school', 'client','classes']));
        //  return view('admin.add_school', compact(['schools','school']));
    }
}
