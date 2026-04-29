<?php

namespace App\Http\Controllers\OfficeDesk;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use App\Models\AdmissionEnquiry;
use Illuminate\Support\Facades\Auth;

class OfficeController extends Controller
{
    public function __construct()
    {

        $this->middleware('guest')->except('logout');
    }
    public function addEnquiry(Request $request, $client)
    {
        $classes = SchoolClass::all();
        return view('dashboard.office_desk.add_enquiry', compact(['client', 'classes']));
    }

    public function storeEnquiryForm(Request $request)
    {
        try {
            // Validate the parent information
            $request->validate([
                'father_name' => 'required|string|max:100',
                'mother_name' => 'nullable|string|max:100',
                'contact_no' => 'nullable|string|max:100',
                'email' => 'nullable|email|max:100',
                'relationship_with_student' => 'nullable|string|max:100',
                'how_to_know_about_us' => 'nullable|string|max:100',
                'address' => 'nullable|string|max:100',
                'student_name' => 'required|array',
                'student_name.*' => 'required|string|max:100', // Each student's name is required
                'current_class' => 'required|array',
                'current_class.*' => 'required|string|max:100', // Each current class is required
                'enquiry_for_class' => 'required|array',
                'enquiry_for_class.*' => 'required|string|max:100', // Each enquiry for class is required
                'current_school' => 'nullable|array',
                'current_school.*' => 'nullable|string|max:100', // Each current school is optional
                'enquiry_status' => 'required|array',
                'enquiry_status.*' => 'required|in:PENDING,TAKE_REG_FORM,COMPLETED', // Each enquiry status is required
            ]);

            // Loop through each student record and save it
            for ($i = 0; $i < count($request->student_name); $i++) {
                AdmissionEnquiry::create([
                    'father_name' => $request->father_name,
                    'mother_name' => $request->mother_name,
                    'contact_no' => $request->contact_no,
                    'email' => $request->email,
                    'relationship_with_student' => $request->relationship_with_student,
                    'student_name' => $request->student_name[$i],
                    'current_class' => $request->current_class[$i],
                    'enquiry_for_class' => $request->enquiry_for_class[$i],
                    'current_school' => $request->current_school[$i] ?? null, // Handle optional fields
                    'enquiry_status' => $request->enquiry_status[$i],
                    'how_to_know_about_us' => $request->how_to_know_about_us,
                    'address' => $request->address,
                    'created_by' => Auth::user()->staff_id, // Assuming you're using authentication
                    'session' => '2025-2026',
                    'enquiry_status_date' =>  now()->addDays(2)->format('Y-m-d')
                ]);
            }

            return response()->json(['message' => 'Enquiries have been submitted successfully!'], 200);
        } catch (\Exception $e) {
            // Log the exception message (optional but recommended for debugging)
            \Log::error('Error updating slogan image: ' . $e->getMessage());

            // Return error message
            return response()->json(['message' => 'Error'.$e->getMessage()], 500);
        }
    }

    public function showEnquiry(Request $request, $client)
    {
        $enquires    = AdmissionEnquiry::where('session','2025-2026')->orderBy('id','Desc')->get();

        return response()->json([
            'enquires'    => $enquires,
        ]);
    }
}
