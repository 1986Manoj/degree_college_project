<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File; // Ensure this is imported
use App\Models\SchoolClass;
use Carbon\Carbon;
use App\Models\Student;
use App\Models\Staff;
use App\Models\Subject;
use App\Models\TransferCertificate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\EmpAttendance;
use App\Models\CustomBackground;

class SchoolManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    public function uploadLogoAndSign(Request $request, $client)
    {
        $schools = School::all();
        return view('dashboard.school.upload_logo_sig', compact(['client', 'schools']));
    }

    public function dummySalarySeet(Request $request, $client)
    {
        $schools = School::all();
        return view('dashboard.school_management.dummySalarySheet', compact(['client', 'schools']));
    }


    // Update school logo
    public function storeOrUpdateSchoolLogo(Request $request)
    {
        try {

            // Validate the request
            $request->validate([
                'school_id' => 'required|string',
                'school_logo' => 'required|image|max:1024', // Max size in KB
            ]);

            // Find the school by slug
            $school = School::where('slug', $request->school_id)->first();

            if ($school) {
                // Retrieve the previous logo path
                $previousLogo = $school->logo;

                // Delete the old logo file if it exists
                if ($previousLogo && File::exists(public_path('storage/' . $previousLogo))) {
                    File::delete(public_path('storage/' . $previousLogo));
                }

                // Prepare data for updating
                $data = []; // Initialize data array
                $picName = null; // Initialize picName variable

                // Handle the new logo file upload
                if ($request->hasFile('school_logo')) {
                    $schoolLogo = $request->file('school_logo');
                    $picName = $school->slug . '/school_logos/' . time() . '.' . $schoolLogo->getClientOriginalExtension(); // Construct new logo filename

                    // Move the uploaded file to the appropriate directory
                    $path = $schoolLogo->move('storage/' . $school->slug . '/school_logos', $picName);

                    // Save the logo path in the data array
                    $data['logo'] = 'storage/' . $picName;
                }

                // Update the school record with new data
                $school->update($data);

                return response()->json(['path' => Storage::url($data['logo'])], 200); // Return the URL of the new logo
            }

            return response()->json(['message' => 'School not found.'], 404);
        } catch (\Exception $e) {
            // Log the exception message (optional but recommended for debugging)
            \Log::error('Error updating school logo: ' . $e->getMessage());

            // Return error message
            return response()->json(['message' => 'Error occurred while updating the school logo. Please try again.'], 500);
        }
    }

    // Update slogan logo
    public function storeOrUpdateSloganImage(Request $request)
    {

        try {
            // Validate the request
            $request->validate([
                'school_id' => 'required|string',
                'slogan_image' => 'required|image|max:1024', // Max size in KB
            ]);

            // Find the school by slug
            $school = School::where('slug', $request->school_id)->first();

            if ($school) {
                // Retrieve the previous logo path
                $previousLogo = $school->slogan_logo;

                // Delete the old logo file if it exists
                if ($previousLogo && File::exists(public_path('storage/' . $previousLogo))) {
                    File::delete(public_path('storage/' . $previousLogo));
                }

                // Prepare data for updating
                $data = []; // Initialize data array
                $picName = null; // Initialize picName variable

                // Handle the new logo file upload
                if ($request->hasFile('slogan_image')) {
                    $schoolSloganLogo = $request->file('slogan_image');
                    $picName = $school->slug . '/slogan_logo/' . time() . '.' . $schoolSloganLogo->getClientOriginalExtension(); // Construct new logo filename

                    // Move the uploaded file to the appropriate directory
                    $path = $schoolSloganLogo->move(public_path('storage/' . $school->slug . '/slogan_logos'), $picName);

                    // Save the logo path in the data array
                    $data['slogan_logo'] = 'storage/' . $picName;
                }

                // Update the school record with new data
                $school->update($data);

                return response()->json(['path' => Storage::url($data['slogan_logo'])], 200); // Return the URL of the new logo

            }

            return response()->json(['message' => 'School not found.'], 404);
        } catch (\Exception $e) {
            // Log the exception message (optional but recommended for debugging)
            \Log::error('Error updating slogan image: ' . $e->getMessage());

            // Return error message
            return response()->json(['message' => 'Error occurred while updating the slogan logo. Please try again.'], 500);
        }
    }

    // Update principal signature
    public function storeOrUpdatePrincipalSignImage(Request $request)
    {



        try {
            $request->validate([
                'school_id' => 'required|string',
                'principal_logo' => 'required|image|max:1024', // Max size 1MB
            ]);

            // Find the school by slug
            $school = School::where('slug', $request->school_id)->first();

            if ($school) {
                // Retrieve the previous logo path
                $previousLogo = $school->principal_sign;

                // Delete the old logo file if it exists
                if ($previousLogo && File::exists(public_path('storage/' . $previousLogo))) {
                    File::delete(public_path('storage/' . $previousLogo));
                }

                // Prepare data for updating
                $data = []; // Initialize data array
                $picName = null; // Initialize picName variable

                // Handle the new logo file upload
                if ($request->hasFile('principal_logo')) {
                    $schoolPrincipalSign = $request->file('principal_logo');
                    $picName = $school->slug . '/principal_signature/' . time() . '.' . $schoolPrincipalSign->getClientOriginalExtension(); // Construct new logo filename

                    // Move the uploaded file to the appropriate directory
                    $path = $schoolPrincipalSign->move('storage/' . $school->slug . '/principal_signature', $picName);

                    // Save the logo path in the data array
                    $data['principal_sign'] = 'storage/' . $picName;
                }

                // Update the school record with new data
                $school->update($data);

                return response()->json(['path' => Storage::url($data['principal_sign'])], 200); // Return the URL of the new logo

            }

            return response()->json(['message' => 'School not found.'], 404);
        } catch (\Exception $e) {
            // Log the exception message (optional but recommended for debugging)

            \Log::error('Error updating principal signature: ' . $e->getMessage());

            // Return error message
            return response()->json(['message' => 'Error occurred while updating the principal signature. Please try again.'], 500);
        }
    }

    // Update manager signature
    public function storeOrUpdateManagerSignatureImage(Request $request)
    {


        try {

            $request->validate([
                'school_id' => 'required|string',
                'signature_image' => 'required|image|max:1024', // Max size 1MB
            ]);

            // Find the school by slug
            $school = School::where('slug', $request->school_id)->first();

            if ($school) {
                // Retrieve the previous logo path
                $previousLogo = $school->manager_sign;

                // Delete the old logo file if it exists
                if ($previousLogo && File::exists(public_path('storage/' . $previousLogo))) {
                    File::delete(public_path('storage/' . $previousLogo));
                }

                // Prepare data for updating
                $data = []; // Initialize data array
                $picName = null; // Initialize picName variable

                // Handle the new logo file upload
                if ($request->hasFile('signature_image')) {
                    $schoolManagerSign = $request->file('signature_image');
                    $picName = $school->slug . '/manager_signature/' . time() . '.' . $schoolManagerSign->getClientOriginalExtension(); // Construct new logo filename

                    // Move the uploaded file to the appropriate directory
                    $path = $schoolManagerSign->move(public_path('storage/' . $school->slug . '/manager_signature'), $picName);

                    // Save the logo path in the data array
                    $data['manager_sign'] = 'storage/' . $picName;
                }

                // Update the school record with new data
                $school->update($data);

                return response()->json(['path' => Storage::url($data['manager_sign'])], 200); // Return the URL of the new logo

            }

            return response()->json(['message' => 'School not found.'], 404);
        } catch (\Exception $e) {
            // Log the exception message (optional but recommended for debugging)
            \Log::error('Error updating manager signature: ' . $e->getMessage());

            // Return error message
            return response()->json(['message' => 'Error occurred while updating the manager signature. Please try again.'], 500);
        }
    }

        // Update manager signature
    public function classWiseCourseStatus(Request $request, $client)
    {
        $classes  = SchoolClass::all();
        $session  = getCurrentSession();
        $students = Student::where('class','ONE')->get();
        $sections      = config('constants.SECTIONS', []);
        $mediums       = config('constants.MEDIUM', []);
        $sides         = config('constants.SIDE', []);
        $streams        = config('constants.STREAM', []);
        $schoolclasses = SchoolClass::where('active_status','YES')->get();
        return view('dashboard.school_management.course.class_wise_course_status', compact(['client','classes','students','session','sections','sides','mediums','streams']));
    }


        // Update manager signature
    public function storeOrUpdatePrimarySchoolImage(Request $request)
    {

        try {

            $request->validate([
                'school_id' => 'required|string',
                'primary_school_logo' => 'required|image|max:1024', // Max size 1MB
            ]);

            // Find the school by slug
            $school = School::where('slug', $request->school_id)->first();

            if ($school) {
                // Retrieve the previous logo path
                $previousLogo = $school->primary_school_logo;

                // Delete the old logo file if it exists
                if ($previousLogo && File::exists(public_path('storage/' . $previousLogo))) {
                    File::delete(public_path('storage/' . $previousLogo));
                }

                // Prepare data for updating
                $data = []; // Initialize data array
                $picName = null; // Initialize picName variable

                // Handle the new logo file upload
                if ($request->hasFile('primary_school_logo')) {
                    $schoolSchoolLogo = $request->file('primary_school_logo');
                    $picName = $school->slug . '/primary_school_logo/' . time() . '.' . $schoolSchoolLogo->getClientOriginalExtension(); // Construct new logo filename

                    // Move the uploaded file to the appropriate directory
                    $path = $schoolSchoolLogo->move('storage/' . $school->slug . '/primary_school_logo', $picName);


                    // Save the logo path in the data array
                    $data['primary_school_logo'] = 'storage/' . $picName;
                }

                // Update the school record with new data
                $school->update($data);

                return response()->json(['path' => Storage::url($data['primary_school_logo'])], 200); // Return the URL of the new logo

            }

            return response()->json(['message' => 'School not found.'], 404);
        } catch (\Exception $e) {
            dd($e->getMessage());
            // Log the exception message (optional but recommended for debugging)
            \Log::error('Error updating primary school logo: ' . $e->getMessage());

            // Return error message
            return response()->json(['message' => 'Error occurred while updating the primary school logo. Please try again.'], 500);
        }
    }

    // Update manager signature
    public function storeOrUpdateSeniorSchoolImage(Request $request)
    {

        try {

            $request->validate([
                'school_id' => 'required|string',
                'senior_school_logo' => 'required|image|max:1024', // Max size 1MB
            ]);

            // Find the school by slug
            $school = School::where('slug', $request->school_id)->first();

            if ($school) {
                // Retrieve the previous logo path
                $previousLogo = $school->senior_school_logo;

                // Delete the old logo file if it exists
                if ($previousLogo && File::exists(public_path('storage/' . $previousLogo))) {
                    File::delete(public_path('storage/' . $previousLogo));
                }

                // Prepare data for updating
                $data = []; // Initialize data array
                $picName = null; // Initialize picName variable

                // Handle the new logo file upload
                if ($request->hasFile('senior_school_logo')) {
                    $schoolSchoolLogo = $request->file('senior_school_logo');
                    $picName = $school->slug . '/senior_school_logo/' . time() . '.' . $schoolSchoolLogo->getClientOriginalExtension(); // Construct new logo filename

                    // Move the uploaded file to the appropriate directory
                    $path = $schoolSchoolLogo->move('storage/' . $school->slug . '/senior_school_logo', $picName);

                    // Save the logo path in the data array
                    $data['senior_school_logo'] = 'storage/' . $picName;
                }

                // Update the school record with new data
                $school->update($data);

                return response()->json(['path' => Storage::url($data['senior_school_logo'])], 200); // Return the URL of the new logo

            }

            return response()->json(['message' => 'School not found.'], 404);
        } catch (\Exception $e) {
            // Log the exception message (optional but recommended for debugging)
            \Log::error('Error updating Senior School logo: ' . $e->getMessage());

            // Return error message
            return response()->json(['message' => 'Error occurred while updating the senior school logo. Please try again.'], 500);
        }
    }

      public function joingLetterFormat(Request $request, $client)
    {
        $schools = School::all();


        $data = [
            'employee_name' => $request->get('name'),
            'address' => $request->get('address'),
            'designation' => $request->get('designation'),
            'department' => $request->get('department'),
            'reporting_to' => $request->get('reporting_to'),
            // Convert date format
            'joining_date' => Carbon::parse($request->get('joining_date'))->format('d/m/Y'),
            'effective_date' => Carbon::parse($request->get('effective_date'))->format('d/m/Y'),
            'employment_type' => $request->get('employment_type'),
            'probation_period' => $request->get('probation_period'),
            'basic_salary' => $request->get('basic_salary'),
            'hra' => $request->get('hra'),
            'ca' => $request->get('ca'),
            'medical_allowance' => $request->get('medical_allowance'),
            'special_allowance' => $request->get('special_allowance'),
            'gross_salary' => $request->get('gross_salary'),
            'annual_ctc' => $request->get('annual_ctc'),
            'company_name' => getSchoolName($client),
            'chairperson_name' => $request->get('chairperson_name')
        ];

        return view('dashboard.school_management.letters.joining_letter_format', compact(['client', 'schools','data']));
    }

    public function officialLetters(Request $request, $client)
    {

        return view('dashboard.school_management.official_letters', compact(['client']));
    }

     public function transferCertificate(Request $request, $client, $id)
    {
        $student = Student::with(['schoolClass'])->where('roll_no', $id)->first();

        if (!$student) {
            return redirect()->back()->with('error', 'Student not found.');
        }

        return view('dashboard.school_management.transfer_cirtificate', compact('client', 'student'));
    }


    public function transferCertificatePrint($client, $transferCertificate)
    {
        $transferCertificate = TransferCertificate::findOrFail($transferCertificate); // Retrieve object from ID

        return view('dashboard.school_management.transferCertificatePrint', compact('client', 'transferCertificate'));
    }


    public function transferCertificateStore(Request $request, $client)
    {
        try{
          $data =  $request->validate([
                'roll_no' => 'required|string|max:255',
                'aadhar_no' => 'required|string|max:255',
                'pen_no' => 'required|string|max:255',
                'apaar_id' => 'nullable|string|max:255',
                'sr_no' => 'required|string|max:255',
                'udies_no' => 'required|string|max:255',
                'pupil_name' => 'required|string|max:255',
                'father_name' => 'required|string|max:255',
                'mother_name' => 'required|string|max:255',
                'nationality' => 'required|string|max:255',
                'religion' => 'nullable|string|max:255',
                'category' => 'nullable|string|max:255',
                'dob' => 'nullable|date',
                'dob_in_words' => 'nullable|string|max:255',
                'last_class_result' => 'nullable|string|max:255',
                'subjects' => 'nullable|string|max:500',
                'last_class' => 'required|string|max:255',
                'last_school_board' => 'nullable|string|max:500',
                'is_promoted_to_next_class' => 'nullable|string|max:10',
                'have_concession' => 'nullable|string|max:10',
                'is_ncc_scout_guide' => 'nullable|string|max:10',
                'last_date' => 'nullable|date',
                'reason_leaving' => 'nullable|string|max:1000',
                'total_working_days' => 'nullable|integer',
                'present_days' => 'nullable|integer',
                'general_conduct' => 'nullable|string|max:255',
                'remarks' => 'nullable|string|max:500',
                'issue_date' => 'nullable|date',
            ]);

            $data['issue_by'] = Auth::user()->name;
            $data['print_count'] = 0;

            // Create a new Transfer Certificate record
            $transferCertificate = TransferCertificate::create($data);

                // Redirect to the print page with parameters
        return redirect()->route('transferCertificatePrint', [
            'client' => $client,
            'transferCertificate' => $transferCertificate->id,
        ]);
        }
    catch(\Exception $e)
    {
        dd($e->getMessage());
    }
    }

    public function transferCertificatePrintUpdate(Request $request, $client)
    {
        try {
            $tcId = $request->transfer_certificate_id;

            // 1. Find the transfer certificate
            $transferCertificate = TransferCertificate::findOrFail($tcId);

            // 2. Increment the print count
            $transferCertificate->print_count += 1;
            $transferCertificate->save();

            // 3. Delete the student (assuming roll_no is linked)
            Student::where('roll_no', $transferCertificate->roll_no)->delete();

            // 4. Return JSON response
            return response()->json([
                'status' => 'success',
                'message' => 'Print count updated and student record deleted.',
                'print_count' => $transferCertificate->print_count,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function showUploadForm(Request $request,$client)
    {
        return view('dashboard.school_management.uploadStaffAttendance', compact(['client']));
    }


public function uploadCsv(Request $request)
{
    $request->validate([
        'csv_file' => 'required|mimes:csv,txt|max:2048',
    ]);

    $file = $request->file('csv_file');
    $handle = fopen($file, 'r');

    $header = fgetcsv($handle);

    while (($row = fgetcsv($handle)) !== false) {
        $data = array_combine($header, $row);

        // 🔎 Find staff by biomatric_id
        $staff = Staff::where('biomatric_id', $data['EmployeeId'])->first();

        if (!$staff) {
            continue; // skip if staff not found
        }

        // Helper function to check if date is valid & not 01-01-1900
        $parseDate = function ($dateString) {
            if (empty($dateString)) {
                return null;
            }
            try {
                $dt = Carbon::createFromFormat('d-m-Y H:i', $dateString);
                return $dt->isSameDay(Carbon::createFromFormat('d-m-Y H:i:s', '01-01-1900 00:00:00'))
                    ? null
                    : $dt->format('Y-m-d H:i:s');
            } catch (\Exception $e) {
                return null; // invalid format
            }
        };

        $inTime  = $parseDate($data['InTime'] ?? null);
        $outTime = $parseDate($data['OutTime'] ?? null);

        // ✅ Insert InTime record
        if ($inTime) {
            EmpAttendance::create([
                'empid'       => $staff->staff_id,
                'name'        => $staff->name ?? $data['EmployeeName'] ?? null,
                'time'        => $inTime,
                'verify_mode' => 'SYSTEM',
                'inout'       => 'IN',
                'event'       => $data['InDeviceId'] ?? null,
                'note'        => $data['AttendanceLogId'] ?? null,
                'add_by'      => 'system',
                'in_time'     => $inTime,
                'out_time'    => null,
                'status'      => $data['statuscode'] ?? null,
            ]);
        }

        // ✅ Insert OutTime record
        if ($outTime) {
            EmpAttendance::create([
                'empid'       => $staff->staff_id,
                'name'        => $staff->name ?? $data['EmployeeName'] ?? null,
                'time'        => $outTime,
                'verify_mode' => 'SYSTEM',
                'inout'       => 'OUT',
                'event'       => $data['InDeviceId'] ?? null,
                'note'        => $data['AttendanceLogId'] ?? null,
                'add_by'      => 'system',
                'in_time'     => null,
                'out_time'    => $outTime,
                'status'      => $data['statuscode'] ?? null,
            ]);
        }
    }

    fclose($handle);

    return redirect()->back()->with('success', 'CSV imported successfully!');
}

  //Student Master View
   public function deletedStudent($client)
{
    // Fetch ONLY soft-deleted students
    $students = Student::onlyTrashed()->get();

    $schoolclasses = SchoolClass::all();

    return view('dashboard.school_management.deletedStudentList', compact(
        'client',
        'students',
        'schoolclasses'
    ));
}


public function restoreStudent($client, $id)
{
    Student::onlyTrashed()->where('id', $id)->restore();

    return back()->with('success', 'Student restored successfully!');
}

  public function storeICardBackground(Request $request, $client)
    {
        // ✅ Validation
        $request->validate([
            'background_image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'uploaded_by' => 'nullable|string'
        ]);

        // ✅ File upload
        if ($request->hasFile('background_image')) {
            $file = $request->file('background_image');
            $fileName = now()->format('Ymd_His').'.'.$file->getClientOriginalExtension();
            $picPath = uploadClientFile($client, 'icardbackground', $file, $fileName);
            // ✅ Save to database
            CustomBackground::create([
                'file_path'   => $picPath,
                'uploaded_by' => $request->uploaded_by,
            ]);

            return back()->with('success', 'Background uploaded successfully!');
        }

        return back()->with('error', 'File upload failed!');
    }

    public function deleteICardBackground($client, $id)
    {
        // Find record
        $background = CustomBackground::findOrFail($id);
        // Delete DB record
        $background->delete();

        return back()->with('success', 'Background deleted successfully!');
    }


}
