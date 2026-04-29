<?php

namespace App\Http\Controllers\StandardSetting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubjectCourse;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use App\Models\Subject;

class SubjectCourseController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function addCourse(Request $request, $client)
    {
        try {
            // Change the database connection dynamically
            changeDB($client);

            // Validate the request data
            $data = $request->validate([
                'class'         => 'required|string|max:50',
                'subject'       => 'required|string|max:50',
                'book_name'     => 'nullable|string|max:100',
                'chapter_no'    => 'required|integer',
                'chapter'       => 'required|string|max:100',
                'target_date'   => 'nullable|date',
                'activity'      => 'nullable|string|max:500',
                'created_by'    => 'required|string|max:100'
            ]);

            // Add the current session to the data
            $data['session'] = getCurrentSession();

            // Check if a record with the same class, subject, chapter_no, and session already exists
            $existingCourse = SubjectCourse::where('class', $data['class'])
                ->where('subject', $data['subject'])
                ->where('chapter_no', $data['chapter_no'])
                ->where('book_name', $data['book_name'])
                ->where('session', $data['session'])
                ->first();

            if ($existingCourse) {
                // Return a response indicating a duplicate entry
                return response()->json([
                    'success' => false,
                    'message' => 'Duplicate entry: A course with the same class, subject, chapter number, and session already exists.',
                    'data' => $existingCourse,
                ], Response::HTTP_CONFLICT); // HTTP 409 Conflict
            }

            // Insert the new record into the database
            $subjectCourse = SubjectCourse::create($data);

            // Return the created record as a response
            return response()->json([
                'success' => true,
                'message' => 'Subject course record created successfully.',
                'data' => $subjectCourse,
            ], Response::HTTP_CREATED);
        } catch (ValidationException $e) {
            // Handle validation errors
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $e->errors(), // Returns the validation errors
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $e) {
            // Handle other exceptions (e.g., database issues)
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred.',
                'error' => $e->getMessage(), // Optional: remove in production for security
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function getCourses(Request $request, $client)
    {
        try {
            // Switch to the appropriate database
            changeDB($client);

            // Validate the input data
            $data = $request->validate([
                'class'   => 'required|string|max:50',
                'subject' => 'required|string|max:50',
                'book_name' => 'nullable|string|max:100',
            ]);
            

        $session = getCurrentSession();
            // Query the SubjectCourse model
            $subjectCourses = SubjectCourse::where('class', $data['class'])
                ->where('session', $session)
                ->where('book_name', $data['book_name'] ?? null)
                ->where('subject', $data['subject'])
                ->get();
            if ($subjectCourses->isEmpty()) {
                // Return a response if no records are found
                return response()->json([
                    'success' => false,
                    'message' => 'No courses found for the specified class, session, and subject.',
                    'data' => [],
                ], Response::HTTP_NOT_FOUND);
            }

            // Return the retrieved records as a response
            return response()->json([
                'success' => true,
                'message' => 'Courses retrieved successfully.',
                'data' => $subjectCourses,
            ], Response::HTTP_OK);
        } catch (ValidationException $e) {
            // Handle validation errors
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $e->errors(), // Returns the validation errors
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $e) {
            // Handle other exceptions
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred.',
                'error' => $e->getMessage(), // Optional: remove in production for security
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    
      public function getSubjectList(Request $request, $client)
    {
        try {
            // Switch to the appropriate database
            changeDB($client);
            $subjects = Subject::all();

            if ($subjects->isEmpty()) {
                // Return a response if no records are found
                return response()->json([
                    'success' => false,
                    'message' => 'No subjects found ..',
                    'data' => [],
                ], Response::HTTP_NOT_FOUND);
            }

            // Return the retrieved records as a response
            return response()->json([
                'success' => true,
                'message' => 'Subjects retrieved successfully.',
                'data' => $subjects,
            ], Response::HTTP_OK);
        } catch (ValidationException $e) {
            // Handle validation errors
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $e->errors(), // Returns the validation errors
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $e) {
            // Handle other exceptions
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred.',
                'error' => $e->getMessage(), // Optional: remove in production for security
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    
      public function updateCourse(Request $request, $client)
    {
        try {
            // Change the database connection dynamically
            changeDB($client);

            // Validate the request data
            $data = $request->validate([
                'id'                   => 'required|integer', // Assume 'id' is an integer
                'book_name'            => 'nullable|string|max:100',
                'chapter_no'           => 'required|integer',
                'chapter'              => 'required|string|max:100',
                'target_date'          => 'nullable|date', // Accept dd/mm/yyyy format as string
                'completion_date'      => 'nullable|date',
                'copy_check_status'    => 'required|string|max:100',
                'copy_check_date'      => 'nullable|date',
                'activity'             => 'nullable|string|max:500',
                'principal_remark'     => 'nullable|string|max:500',
                'teacher_remark'       => 'nullable|string|max:500',
                'updated_by'           => 'required|string|max:100',
            ]);

            // Check if the course exists
            $subjectCourse = SubjectCourse::find($data['id']);
            if (!$subjectCourse) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chapter not found.',
                ], Response::HTTP_NOT_FOUND);
            }

            // Check for duplicate record (excluding the current record being updated)
            $duplicate = SubjectCourse::where('class', $subjectCourse->class)
                ->where('subject', $subjectCourse->subject)
                ->where('chapter_no', $data['chapter_no'])
                ->where('session', $subjectCourse->session)
                ->where('id', '!=', $subjectCourse->id) // Exclude current record
                ->exists();

            // Update the fields in the SubjectCourse model
            $subjectCourse->book_name         = $data['book_name'];
            $subjectCourse->chapter_no        = $data['chapter_no'];
            $subjectCourse->chapter           = $data['chapter'];
            $subjectCourse->copy_check_status = $data['copy_check_status'];
            $subjectCourse->copy_check_date = $data['copy_check_date'];
            
            $subjectCourse->completion_date   = $data['completion_date'];
            $subjectCourse->target_date       = $data['target_date'];
            $subjectCourse->activity          = $data['activity'] ?? $subjectCourse->activity;
            $subjectCourse->principal_remark  = $data['principal_remark'] ?? $subjectCourse->principal_remark;
            $subjectCourse->teacher_remark    = $data['teacher_remark'] ?? $subjectCourse->teacher_remark;
            $subjectCourse->updated_by        = $data['updated_by'];
            

            // Save the updated model
            $subjectCourse->save();

            return response()->json([
                'success' => true,
                'message' => 'Course updated successfully.',
                'data'    => $subjectCourse,
            ], Response::HTTP_OK);

        } catch (ValidationException $e) {
            // Handle validation errors
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors'  => $e->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $e) {
            // Handle other exceptions
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred.',
                'error'   => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
