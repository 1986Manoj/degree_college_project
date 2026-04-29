<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use Illuminate\Validation\Rule;
use App\Models\Staff;
use App\Models\EmpAttendance;
use App\Models\LeaveConsideration;
use App\Models\Subject;
use App\Models\ResultMark;
use App\Models\User;
use function PHPUnit\Framework\isEmpty;

class ImportDataController extends Controller
{
    private $results    = "";
    private $fileStatus = 'SUCCESS';
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    //
    public function importData($client)
    {
        // $schools        = School::all();
        $school         = null;
        return view('dashboard.import_data', compact(['client']));
    }
    protected function uploadImportData(Request $request)
    {
        try {

            $request->validate([
                'csv_file' => 'required|mimes:csv,txt',
                'import_type' => 'required|in:student,staff,staff_attandance,subject,result,leave_considerations', // Add other import types as needed
            ]);

            $file = $request->file('csv_file');
            $importType = $request->input('import_type');
            $client   = getCurrentClientName($request->path());
            // Process the CSV file
            $csvData = array_map('str_getcsv', file($file));
            $header = array_shift($csvData); // Remove the header row

            $validationStatus =  $importType === 'result' ? 'SUCCESS'  : $this->checkCSVFileColumnsAreValid($csvData, $header, $importType);
            if ($validationStatus === 'SUCCESS') {
                switch ($importType) {
                    case 'student':
                        $this->uploadStudent($csvData, $header,$client);
                        break;
                    case 'staff':
                        $this->uploadStaff($csvData, $header, $client);
                        break;
                    case 'staff_attandance':
                        $this->uploadStaffAttendance($csvData, $header);
                        break;
                    case 'subject':
                        $this->uploadSubject($csvData, $header);
                        break;
                    case 'result':
                        $this->uploadResult($csvData, $header);
                        break;
                    case 'leave_considerations':
                        $this->uploadLeaveConsideration($csvData, $header);
                        break;
                }
            }

            $isFileUploaded          = 'YES';
            $records                 = $this->results;
            $fileValidationStatus    = $this->fileStatus;
            $client                  = getCurrentClientName($request->path());
            $redirectTo = route('import_data', [
                'client'                 => getCurrentClientName($request->path()),
                'isFileUploaded'        => 'YES',
                'records'               => $this->results,
                'fileValidationStatus'  => $this->fileStatus
            ]);
            //You can customize the redirect after registration
            return redirect($redirectTo);
            //   return redirect()->back()->with([
            //     'client'                 => getCurrentClientName($request->path()),
            //      'isFileUploaded'        => 'YES',
            //      'records'               => $this->results,
            //      'fileValidationStatus'  => $this->fileStatus
            //  ]);
            // return view('dashboard.import_data', compact(['client','isFileUploaded','records','fileValidationStatus']));
            //   $data = [
            //     'client'                 => getCurrentClientName($request->path()),
            //     'isFileUploaded'         => 'YES',
            //     'records'                => $this->results,
            //     'fileValidationStatus'   => $this->fileStatus,
            // ];

            // return view('dashboard.import_data', $data);
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    // Check CSV is valid or not
    public function checkCSVFileColumnsAreValid($csvData, $header, $importType)
    {
        try {
            $rowIndex = 1;
            $flag     = 0;

            foreach ($csvData as $record) {
                $recordWithHeader = array_combine($header, $record);
                $validator             = null;

                switch ($importType) {
                    case 'student':
                        $validator = Validator::make($recordWithHeader, studentRule());
                        break;
                    case 'staff':
                        $validator = Validator::make($recordWithHeader, staffRule());
                        break;
                    case 'staff_attandance':
                        $validator = Validator::make($recordWithHeader, staffAttendanceRule());
                        break;
                    case 'subject':
                        $validator = Validator::make($recordWithHeader, subjectRule());
                        break;
                    case 'leave_considerations':
                        $validator = Validator::make($recordWithHeader, leaveConsiderationsRule());
                        break;
                }

                if ($validator->fails()) {
                    dd($rowIndex, $recordWithHeader, $validator->errors());
                    $errors           = $validator->errors();
                    $this->results    = $this->results = $this->results . $rowIndex . '#' . $errors . ',';
                    $this->fileStatus = 'FAIL';
                    $flag             = 1;
                }
                $rowIndex++;
            }

            if ($flag === 1)
                return "FAILED";
            else
                return "SUCCESS";
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    // public function uploadStudent($csvData, $header, $client)
    // {
    //     try {
    //         $rowIndex = 1;
    //         foreach ($csvData as $row) {
    //             $data = array_combine($header, $row);

    //             // Convert the date format for MySQL
    //             if (isset($data['admission_date'])) {
    //                 $data['admission_date'] = date('Y-m-d', strtotime($data['admission_date']));
    //             }
    //             // Convert the date format for MySQL
    //             if (isset($data['dob'])) {
    //                 $data['dob'] = date('Y-m-d', strtotime($data['dob']));
    //             }

    //             // Set empty values to null
    //             $data = array_map(function ($value) {
    //                 return $value === '' ? null : $value;
    //             }, $data);

    //             $rollno   = generateUniqueID('student',getCurrentClientName($client));
    //             $data['roll_no']                  = $rollno;
    //             // Check if the record already exists
    //             $existingRecord = Student::where('roll_no', $data['roll_no'])
    //                 //->orWhere('reg_id', $data['reg_id'])
    //                 ->first();

    //             if (!$existingRecord) {
    //                 // Record does not exist, insert into the student table
    //                   $data['student_full_name']  = getFullName($data['first_name'],$data['middle_name'],$data['last_name']);
    //                 $data['subjects_group']     = json_encode(["HINDI","ENGLISH","MATHEMATICS"]);
    //                 Student::create($data);
    //                 $this->results = $this->results . $rowIndex . '#' . 'A' . ',';
    //             } else {
    //                 // Record already exists, reject insertion
    //                 $this->results = $this->results . $rowIndex . '#' . 'D' . ',';
    //             }
    //             $rowIndex = $rowIndex + 1;
    //         }
    //     } catch (\Exception $e) {
    //         dd($e->getMessage());
    //     }
    // }

  public function uploadStudent($csvData, $header, $client)
    {
        try {
            $rowIndex = 1;
            foreach ($csvData as $row) {
                $data = array_combine($header, $row);

                // Convert the date format for MySQL
                if (isset($data['admission_date'])) {
                    $data['admission_date'] = date('Y-m-d', strtotime($data['admission_date']));
                }
                // Convert the date format for MySQL
                if (isset($data['dob'])) {
                    $data['dob'] = date('Y-m-d', strtotime($data['dob']));
                }

                // Set empty values to null
                $data = array_map(function ($value) {
                    return $value === '' ? null : $value;
                }, $data);

                // $tempRoll = $data['roll_no'] ? generateTempRollNo($data['class'], $data['roll_no']) : null;
                $rollno   = generateUniqueID('student',getCurrentClientName($client));
                $data['roll_no']                  = 'HPS'.$data['roll_no'];//$rollno;
                // $data['class_roll_no']            = $tempRoll ?? $rollno;

                // Check if the record already exists
                $existingRecord = Student::where('roll_no', $data['roll_no'])
                    //->orWhere('reg_id', $data['reg_id'])
                    ->first();

                if (!$existingRecord) {
                    $data['student_full_name']  = getFullName($data['first_name'],$data['middle_name'],$data['last_name']);
                    $data['subjects_group']     = json_encode(["HINDI","ENGLISH","MATHEMATICS"]);
                    // Record does not exist, insert into the student table
                    Student::create($data);
                    $this->results = $this->results . $rowIndex . '#' . 'A' . ',';
                } else {
                    // Record already exists, reject insertion
                    $this->results = $this->results . $rowIndex . '#' . 'D' . ',';
                }
                $rowIndex = $rowIndex + 1;
            }
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    public function uploadStaff($csvData, $header, $client)
    {
        $rowIndex = 1;
        foreach ($csvData as $row) {
            $data = array_combine($header, $row);

            // Convert the date format for MySQL
            if (isset($data['joining_date'])) {
                $data['joining_date'] = date('Y-m-d', strtotime($data['joining_date']));
            }
            // Convert the date format for MySQL
            if (isset($data['dob'])) {
                $data['dob'] = date('Y-m-d', strtotime($data['dob']));
            }

            // Set empty values to null
            $data = array_map(function ($value) {
                return $value === '' ? null : $value;
            }, $data);

            // Check if the record already exists
            $existingRecord = Staff::where('staff_id', $data['staff_id'])
                ->first();

            if (!$existingRecord) {
                // Record does not exist, insert into the student table
                   $data['staff_id'] = generateUniqueID('staff', $client);
                $data['email'] = $data['staff_id'].'@test.com';
                $data['active_status'] = 'ACTIVE';
                $data['full_name'] = getFullName($data['first_name'],$data['middle_name'],$data['last_name']);
                  $staff=  Staff::create($data);
                if($staff)
                {
                    $user = User::create([
                        'name'              => getFullName($staff->first_name,$staff->middle_name,$staff->last_name),
                        'job_title'         => $staff->post,
                        'active_status'     => 'ACTIVE',
                        'email'             => $staff->email,
                        'password'          => Hash::make('98765'), // Always hash passwords
                        'staff_id'          => $staff->staff_id,
                        'pic'               => $staff->pic
                    ]);
                }
                $this->results = $this->results . $rowIndex . '#' . 'A' . ',';
            } else {
                // Record already exists, reject insertion
                $this->results = $this->results . $rowIndex . '#' . 'D' . ',';
            }
            $rowIndex = $rowIndex + 1;
        }
    }

    public function uploadStaffAttendance($csvData, $header)
    {


        foreach ($csvData as $row) {
            $data = array_combine($header, $row);

            // Set empty values to null
            $data = array_map(function ($value) {
                return $value === '' ? null : $value;
            }, $data);

            $transformData = [
                'empid'        => $data['ID'],
                'name'         => $data['Name'],
                'time'         => $data['Time'],
                'verify_mode'  => $data['Verify mode'],
                'inout'        => $data['Inout'],
                'event'        => $data['Event'],
                'note'         => $data['Note'],
                'add_by'       => !empty($data['Add_By']) ? $data['Add_By'] : 'IMPORT'
            ];

            EmpAttendance::create($transformData);
        }
    }
    public function uploadSubject($csvData, $header)
    {
        foreach ($csvData as $row) {
            $data = array_combine($header, $row);

            // Set empty values to null
            $data = array_map(function ($value) {
                return $value === '' ? null : $value;
            }, $data);

            $transformData = [
                'subject_name' => $data['subject_name'],
                'slug'         => generateSlug($data['subject_name']),
                'stream'       => $data['stream'],
            ];

            // Check if subject with the same slug already exists
            $existingSubject = Subject::where('slug', $transformData['slug'])->first();

            // If subject with the same slug doesn't exist, create a new one
            if (!$existingSubject) {
                Subject::create($transformData);
            }
        }
    }

public function uploadResult($csvData, $header)
{
    // 1. Headers clean karein
    $cleanHeaders = array_map(fn($h) => trim($h), $header);

    // Caching for Speed
    $examCache = [];
    $settingCache = [];
    $studentCache = [];

    // Row number track karne ke liye (Header row ko chhod kar index 2 se shuru hota hai)
    $rowNumber = 1;

    foreach ($csvData as $row) {
        $rowNumber++; // Har loop mein row count badhayein

        if (empty($row) || count($row) < count($header)) continue;

        $data = array_combine($cleanHeaders, $row);

        // 2. Base Information
        $rollNo  = $data['roll_no']  ?? null;
        $examId  = $data['exam_id']  ?? null;
        $csvClass   = $data['class']    ?? null;
        $csvSection = $data['section']  ?? null;

        if (!$rollNo || !$examId) continue;

        // ✅ VALIDATION 1: Student check (Roll No, Class, Section matching)
        if (!isset($studentCache[$rollNo])) {
            $studentCache[$rollNo] = \App\Models\Student::where('roll_no', $rollNo)->first();
        }

        $student = $studentCache[$rollNo];

        // Check if student exists
        if (!$student) {
            dd("Error at CSV Row #{$rowNumber}: Roll No '{$rollNo}' Student table mein nahi mila.");
        }

        // Check if Class and Section match the database
        // (strcasecmp use kiya hai taaki 'five' aur 'FIVE' match ho sakein)
        if (strcasecmp($student->class, $csvClass) !== 0 || strcasecmp($student->section, $csvSection) !== 0) {
            dd([
                'error' => "CSV Row #{$rowNumber}: Student Class/Section mismatch.",
                'roll_no' => $rollNo,
                'csv_data' => ['class' => $csvClass, 'section' => $csvSection],
                'db_data'  => ['class' => $student->class, 'section' => $student->section]
            ]);
        }

        // Exam model fetch
        if (!isset($examCache[$examId])) {
            $examCache[$examId] = \App\Models\Exam::find($examId);
        }
        $exam = $examCache[$examId];
        if (!$exam) {
            dd("Error at CSV Row #{$rowNumber}: Exam ID '{$examId}' database mein nahi mila.");
        }

        // 3. Subjects Processing (Index 4 onwards)
        $subjectColumns = array_slice($cleanHeaders, 4);

        foreach ($subjectColumns as $subjectSlug) {
            $rawMarks = $data[$subjectSlug] ?? null;

            if ($rawMarks === null || $rawMarks === '') continue;

            // Absent Logic
            $isAbsent = (strtoupper(trim($rawMarks)) === 'A');
            $finalObtainMarks = $isAbsent ? 0 : (int)$rawMarks;

            // 4. ExamSubjectSetting fetch karein
            $cacheKey = $examId . '_' . $subjectSlug;
            if (!isset($settingCache[$cacheKey])) {
                $settingCache[$cacheKey] = \App\Models\ExamSubjectSetting::where('exam_id', $examId)
                    ->where('subject_id', $subjectSlug)
                    ->first();
            }

            $setting = $settingCache[$cacheKey];

            // Agar setting nahi hai toh skip ya error (aapki choice)
            if (!$setting) continue;

            // ✅ VALIDATION 2: Max Marks Check
            $maxMarks = (int)$setting->theory_max_marks;
            if (!$isAbsent && $finalObtainMarks > $maxMarks) {
                dd([
                    'error' => "CSV Row #{$rowNumber}: Obtained marks are greater than Max marks.",
                    'roll_no' => $rollNo,
                    'subject' => $subjectSlug,
                    'max_marks_limit' => $maxMarks,
                    'csv_marks_found' => $finalObtainMarks
                ]);
            }

            // 5. Final Database Entry
            \App\Models\ExamMark::updateOrCreate(
                [
                    'roll_no'      => $rollNo,
                    'exam_id'      => $exam->id,
                    'subject_slug' => $subjectSlug,
                ],
                [
                    'exam_slug'           => $exam->exam_slug,
                    'subject_name'        => $setting->subject_name,
                    'class'               => $csvClass,
                    'section'             => $csvSection,
                    'theory_max_marks'    => $maxMarks,
                    'theory_obtain_marks' => $finalObtainMarks,
                    'session'             => $exam->session ?? date('Y'),
                    'is_absent'           => $isAbsent ? 1 : 0,
                    'updated_at'          => now(),
                    'created_by'          => 'IMPORT'
                ]
            );
        }
    }
}

    public function uploadLeaveConsideration($csvData, $header)
    {
        foreach ($csvData as $row) {
            $data = array_combine($header, $row);

            // Set empty values to null
            $data = array_map(function ($value) {
                return $value === '' ? null : $value;
            }, $data);

            $transformData = [
                'staff_id'         => $data['staff_id'],
                'for_month'        => $data['for_month'],
                'half_leave'       => $data['half_leave'],
                'full_leave'       => $data['full_leave'],
            ];



                LeaveConsideration::create($transformData);

        }
    }
}
