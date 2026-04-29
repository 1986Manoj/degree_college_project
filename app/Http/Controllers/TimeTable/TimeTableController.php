<?php

namespace App\Http\Controllers\TimeTable;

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
use App\Models\Subject;
use App\Models\Staff;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Timetable;
use Carbon\Carbon;
class TimeTableController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    public function timeTablePanel($client)
    {
        return view('dashboard.timetable.time_table', compact(['client']));
    }

    public function getClassSubjectStaffList(Request $request, $client)
    {
         changeDB($client);
        $classes    = SchoolClass::where('active_status', 'YES')->get();
        $subjects   = Subject::all();
        $staffs     = Staff::whereNotIn('post', ['MAINTENANCE_WORKER', 'DRIVER'])->get();
        return response()->json([
            'classes'    => $classes,
            'subjects'   => $subjects,
            'staffs'     => $staffs
        ]);
    }
    
     public function getClassSubjectAllStaffList(Request $request, $client)
    {
         changeDB($client);
        $classes    = SchoolClass::where('active_status', 'YES')->get();
        $subjects   = Subject::all();
        $staffs     = Staff::all();
        return response()->json([
            'classes'    => $classes,
            'subjects'   => $subjects,
            'staffs'     => $staffs
        ]);
    }

    // public function storeTimeTable(Request $request, $client)
    // {
    //     // Get the periods from the request
    //     $periods = $request->input('periods');

    //     // Create an empty array to hold the rows to be inserted
    //     $insertData = [];

    //     foreach ($periods as $periodIndex => $period) {
    //         // Extract common period info
    //         $startTime = $period['start_time'];
    //         $endTime = $period['end_time'];
    //         $isBreak = $period['is_break'];

    //         // Skip if start_time and end_time are not provided
    //         if (empty($startTime) || empty($endTime)) {
    //             continue; // Skip this period if start or end time is not provided
    //         }

    //         // If the period contains classes (not a break)
    //         if ($isBreak == 'false') {
    //             // Iterate over the days in the classes array
    //             foreach ($period['classes'] as $day => $dayClasses) {
    //                 // Iterate over each class scheduled for that day
    //                 foreach ($dayClasses as $classIndex => $classData) {
    //                     // Prepare a row for each class, day, period combination
    //                     $insertData[] = [
    //                         'period' => $periodIndex + 1, // Optional: depends on how you store periods
    //                         'day' => $day, // E.g. "Monday"
    //                         'class' => $classData['class'] ?? null, // If 'class' is not set, it defaults to null
    //                         'section' => $classData['section'] ?? null, // Defaults to null if not set
    //                         'subject' => $classData['subject'] ?? null, // Defaults to null if not set
    //                         'staff_id' => $classData['teacher'] ?? null, // Defaults to null if not set
    //                         'start_time' => $startTime, // E.g. "23:48"
    //                         'end_time' => $endTime, // E.g. "02:48"
    //                         'created_at' => now(), // Laravel's timestamp helper
    //                         'updated_at' => now(), // Laravel's timestamp helper
    //                         'add_by' => Auth::user()->id,
    //                         'is_break' => 0 // Not a break period
    //                     ];
    //                 }
    //             }
    //         } else {
    //             // Handle break period
    //             $insertData[] = [
    //                 'period' => $periodIndex + 1, // Optional: depends on how you store periods
    //                 'day' => null, // No specific day for a break period, set to null
    //                 'class' => null, // No class during a break
    //                 'section' => null, // No section during a break
    //                 'subject' => null, // No subject during a break
    //                 'staff_id' => null, // No teacher during a break
    //                 'start_time' => $startTime, // E.g. "23:48"
    //                 'end_time' => $endTime, // E.g. "02:48"
    //                 'created_at' => now(), // Laravel's timestamp helper
    //                 'updated_at' => now(), // Laravel's timestamp helper
    //                 'add_by' => Auth::user()->id,
    //                 'is_break' => 1 // It is a break period
    //             ];
    //         }
    //     }

    //     // First, remove all existing records for this timetable
    //     Timetable::truncate(); // This will delete all records from the Timetable table

    //     // Insert the data into the database
    //     if (!empty($insertData)) {
    //         Timetable::insert($insertData);
    //     }

    //     return response()->json(['message' => 'Timetable saved successfully']);
    // }
public function storeTimeTable(Request $request, $client)
{
    // Get the periods from the request
    $periods = $request->input('periods');

    // Create an empty array to hold the rows to be inserted
    $insertData = [];

    foreach ($periods as $periodIndex => $period) {
        // Extract common period info
        $startTime = $period['start_time'];
        $endTime = $period['end_time'];
        $isBreak = $period['is_break'];

        // Skip if start_time and end_time are not provided
        if (empty($startTime) || empty($endTime)) {
            continue; // Skip this period if start or end time is not provided
        }

        // If the period contains classes (not a break)
        if ($isBreak == 'false') {
            // Iterate over the days in the classes array
            foreach ($period['classes'] as $day => $dayClasses) {
                // Iterate over each class scheduled for that day
                foreach ($dayClasses as $classIndex => $classData) {
                    // Prepare a row for each class, day, period combination
                    $insertData[] = [
                        'period' => $periodIndex + 1, // Optional: depends on how you store periods
                        'day' => $day, // E.g. "Monday"
                        'class' => $classData['class'] ?? null, // If 'class' is not set, it defaults to null
                        'section' => $classData['section'] ?? null, // Defaults to null if not set
                        'subject' => $classData['subject'] ?? null, // Defaults to null if not set
                        'staff_id' => $classData['teacher'] ?? null, // Defaults to null if not set
                        'start_time' => $startTime, // E.g. "23:48"
                        'end_time' => $endTime, // E.g. "02:48"
                        'created_at' => now(), // Laravel's timestamp helper
                        'updated_at' => now(), // Laravel's timestamp helper
                        'add_by' => Auth::user()->id,
                        'is_break' => 0 // Not a break period
                    ];
                }
            }
        } else {
            // Handle break period
            $insertData[] = [
                'period' => $periodIndex + 1, // Optional: depends on how you store periods
                'day' => null, // No specific day for a break period, set to null
                'class' => null, // No class during a break
                'section' => null, // No section during a break
                'subject' => null, // No subject during a break
                'staff_id' => null, // No teacher during a break
                'start_time' => $startTime, // E.g. "23:48"
                'end_time' => $endTime, // E.g. "02:48"
                'created_at' => now(), // Laravel's timestamp helper
                'updated_at' => now(), // Laravel's timestamp helper
                'add_by' => Auth::user()->id,
                'is_break' => 1 // It is a break period
            ];
        }
    }

    // First, remove all existing records for this timetable
    Timetable::truncate(); // This will delete all records from the Timetable table

    // Insert the data into the database in chunks to prevent exceeding limits
    if (!empty($insertData)) {
        $chunks = array_chunk($insertData, 100); // Split the data into chunks of 500 records
        foreach ($chunks as $chunk) {
            Timetable::insert($chunk);
        }
    }

    return response()->json(['message' => 'Timetable saved successfully']);
}



    function getTimetableJson()
    {
        // Retrieve timetable data from the model, grouped by period (start_time, end_time)
        $timetable = Timetable::with(['teacher'])
            ->orderBy('start_time')
            ->get();

        $periods = [];

        // Loop through the timetable data and organize it
        foreach ($timetable as $entry) {
            // Find if the period already exists in $periods
            $existingPeriodKey = array_search($entry->start_time . $entry->end_time, array_column($periods, 'start_end'));

            // If the period doesn't exist, create a new period entry
            if ($existingPeriodKey === false) {
                $existingPeriodKey = count($periods);

                $periods[$existingPeriodKey] = [
                    'start_time' => $entry->start_time,
                    'end_time'   => $entry->end_time,
                    'is_break'   => $entry->is_break == 0 ? false : true,  // Set to true if this period is a break
                    'classes'    => [
                        'monday'    => [],
                        'tuesday'   => [],
                        'wednesday' => [],
                        'thursday'  => [],
                        'friday'    => [],
                        'saturday'  => [],
                    ],
                    'start_end' => $entry->start_time . $entry->end_time  // Helper to match periods
                ];
            }

            // Append the class data under the correct day
            $day = strtolower($entry->day); // Convert day to lowercase to match 'monday', 'tuesday', etc.

            $periods[$existingPeriodKey]['classes'][$day][] = [
                'class'    => $entry->class,
                'section'  => $entry->section,
                'subject'  => $entry->subject,
                'teacher'  => $entry->teacher->id ?? $entry->staff_id,  // Use teacher relationship to fetch teacher id or fallback to staff_id
            ];
        }

        // Remove the helper key 'start_end' before returning the result
        foreach ($periods as &$period) {
            unset($period['start_end']);
        }

        // Return the response in JSON format
        return response()->json([
            'periods' => $periods
        ]);
    }

    public function studentTimeTable(Request $request, $client)
    {
        $classes    = SchoolClass::where('active_status', 'YES')->get();

        return view('dashboard.timetable.student_time_table', compact(['client', 'classes']));
    }

    public function studentTimeTableClassWise(Request $request, $client)
    {

        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');

        // Retrieve timetable data from the model, grouped by period (start_time, end_time)
        $timetable = Timetable::with(['teacher'])
            ->where('class', $classId)
            ->where('section', $sectionId)
            ->orWhere('is_break', 1)
            ->orderBy('period')
            ->get();

        $periods = [];

        // Loop through the timetable data and organize it
        foreach ($timetable as $entry) {
            // Find if the period already exists in $periods
            $existingPeriodKey = array_search($entry->start_time . $entry->end_time, array_column($periods, 'start_end'));

            // If the period doesn't exist, create a new period entry
            if ($existingPeriodKey === false) {
                $existingPeriodKey = count($periods);

                $periods[$existingPeriodKey] = [
                    'start_time' => $entry->start_time,
                    'end_time'   => $entry->end_time,
                    'is_break'   => $entry->is_break == 0 ? false : true,  // Set to true if this period is a break
                    'classes'    => [
                        'monday'    => [],
                        'tuesday'   => [],
                        'wednesday' => [],
                        'thursday'  => [],
                        'friday'    => [],
                        'saturday'  => [],
                    ],
                    'start_end' => $entry->start_time . $entry->end_time  // Helper to match periods
                ];
            }

            // Append the class data under the correct day
            $day = strtolower($entry->day); // Convert day to lowercase to match 'monday', 'tuesday', etc.
            $teacherName = $entry->teacherDetail ? getFullName($entry->teacherDetail->first_name, $entry->teacherDetail->middle_name, $entry->teacherDetail->last_name) : '';
            $periods[$existingPeriodKey]['classes'][$day][] = [
                'class'    => $entry->class,
                'section'  => $entry->section,
                'subject'  => $entry->subjectDetail ? $entry->subjectDetail->subject_name : '',
                'teacher'  => $entry->teacherDetail ? $teacherName : '',  // Use teacher relationship to fetch teacher id or fallback to staff_id
            ];
        }

        // Remove the helper key 'start_end' before returning the result
        foreach ($periods as &$period) {
            unset($period['start_end']);
        }

        // Return the response in JSON format
        return response()->json([
            'periods' => $periods
        ]);
    }

    public function staffTimeTable(Request $request, $client)
    {
        $staffs     = Staff::whereNotIn('post', ['MAINTENANCE_WORKER', 'DRIVER'])->get();
        return view('dashboard.timetable.staff_time_table', compact(['client', 'staffs']));
    }

    public function staffTimeTableByStaffId(Request $request, $client)
    {

        $staffId = $request->input('staff_id');

        // Retrieve all periods (including breaks) to get the full period range
        $allPeriods = Timetable::select('start_time', 'end_time', 'period', 'is_break')
            ->distinct()
            ->orderBy('period')
            ->get();

        // Retrieve the specified teacher's timetable
        $teacherTimetable = Timetable::with(['teacher', 'subjectDetail', 'schoolClass'])
            ->where('staff_id', $staffId)
            ->orderBy('period')
            ->get();

        // Prepare the days of the week
        $daysOfWeek = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];

        $periods = [];

        // Loop through all available periods
        foreach ($allPeriods as $period) {
            $periodData = [
                'start_time' => $period->start_time,
                'end_time'   => $period->end_time,
                'period'     => $period->period,
                'is_break'   => $period->is_break == 0 ? false : true, // Set to true if this period is a break
                'classes'    => [
                    'monday'    => [],
                    'tuesday'   => [],
                    'wednesday' => [],
                    'thursday'  => [],
                    'friday'    => [],
                    'saturday'  => [],
                ],
                'start_end'  => $period->start_time . $period->end_time,  // Helper to match periods
            ];

            // If this period is a break, mark it as "Lunch Break" for all days
            if ($period->is_break) {
                foreach ($daysOfWeek as $day) {
                    $periodData['classes'][$day][] = [
                        'class'    => '',
                        'section'  => '',
                        'subject'  => 'Lunch Break',  // Mark as Lunch Break when it's a break period
                        'teacher'  => '',             // No teacher for the break
                    ];
                }
            } else {
                // Loop through each day of the week
                foreach ($daysOfWeek as $day) {
                    // Find if the teacher has any class scheduled during this period on this day
                    $classForDayAndPeriod = $teacherTimetable->first(function ($entry) use ($period, $day) {
                        return strtolower($entry->day) === $day && $entry->period == $period->period;
                    });

                    if ($classForDayAndPeriod) {
                        // If a class exists for this period, add it to the timetable
                        $teacherName = $classForDayAndPeriod->teacherDetail ? getFullName(
                            $classForDayAndPeriod->teacherDetail->first_name,
                            $classForDayAndPeriod->teacherDetail->middle_name,
                            $classForDayAndPeriod->teacherDetail->last_name
                        ) : '';

                        $periodData['classes'][$day][] = [
                            'class'    => $classForDayAndPeriod->schoolClass ? $classForDayAndPeriod->schoolClass->class_name : '', // No relation, use class directly from timetable
                            'section'  => $classForDayAndPeriod->section, // No relation, use section directly from timetable
                            'subject'  => $classForDayAndPeriod->subjectDetail ? $classForDayAndPeriod->subjectDetail->subject_name : '',
                            'teacher'  => $teacherName, // Use teacher relationship to fetch teacher name
                        ];
                    } else {
                        // If no class is found, create a blank entry
                        $periodData['classes'][$day][] = [
                            'class'    => '',
                            'section'  => '',
                            'subject'  => 'Free Period', // You can customize this to whatever you want for blank slots
                            'teacher'  => '', // No teacher for a free period
                        ];
                    }
                }
            }

            // Add this period to the periods array
            $periods[] = $periodData;
        }

        // Return the structured periods (you can return it in a view or as a JSON response)
        return response()->json([
            'periods' => $periods,
        ]);
    }


    public function teacherAvailabilityTimetablePage(Request $request, $client)
    {
        return view('dashboard.timetable.proxy_list', compact(['client']));
    }

    public function teacherAvailabilityTimetable(Request $request, $client)
    {

        // Retrieve all periods (including breaks) to get the full period range
        $allPeriods = Timetable::select('start_time', 'end_time', 'period', 'is_break')
            ->distinct()
            ->orderBy('period')
            ->get();

        // Retrieve all teachers' timetables, not just the specified teacher
        $allTeachersTimetable = Timetable::with(['teacher', 'subjectDetail', 'schoolClass'])
            ->orderBy('period')
            ->get();

        // Prepare the days of the week
        $daysOfWeek = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];

        // Create an empty array to hold free teacher data
        $freeTeachersPeriodWise = [];

        // Create a list of unique teachers for easy lookup
        $teachers = Staff::whereNotIn('post', ['MAINTENANCE_WORKER', 'DRIVER'])->get();

        // Loop through all available periods
        foreach ($allPeriods as $period) {
            // Skip periods marked as break (Lunch Break)
            if ($period->is_break) {
                continue;
            }

            // Initialize the period's free teacher list
            $periodData = [
                'period'     => $period->period,
                'start_time' => $period->start_time,
                'end_time'   => $period->end_time,
                'days'       => []
            ];

            // Loop through each day of the week
            foreach ($daysOfWeek as $day) {
                // Get the list of teachers scheduled to teach during this period on this day
                $teachersScheduledForPeriod = $allTeachersTimetable->filter(function ($entry) use ($period, $day) {
                    return strtolower($entry->day) === $day && $entry->period == $period->period;
                });

                // Collect teacher IDs that are busy during this period
                $busyTeacherIds = $teachersScheduledForPeriod->pluck('staff_id')->toArray();

                // Find the free teachers by excluding busy teachers from the full teacher list
                $freeTeachers = $teachers->filter(function ($teacher) use ($busyTeacherIds) {
                    return !in_array($teacher->staff_id, $busyTeacherIds);
                });

                // Initialize the free teachers list for this day
                $freeTeachersList = [];

                // Add each free teacher to the day's free teacher list
                foreach ($freeTeachers as $freeTeacher) {
                    $freeTeachersList[] = [
                        'teacher_id'   => $freeTeacher->staff_id,
                        'teacher_name' => getFullName($freeTeacher->first_name, $freeTeacher->middle_name, $freeTeacher->last_name),
                    ];
                }

                // Add the free teachers for this day under the current period
                $periodData['days'][$day] = $freeTeachersList;
            }

            // Add this period's data to the free teachers period-wise array
            $freeTeachersPeriodWise[] = $periodData;
        }

        // Return the list of free teachers period-wise and day-wise as a JSON response
        return response()->json([
            'free_teachers_period_wise' => $freeTeachersPeriodWise,
        ]);
    }
     public function copyTimetableRecords(Request $request)
    {
        // Get the target and source day and period from the request
        $targetDay    = $request->input('targetDay');
        $targetPeriod = $request->input('targetPeriod');
        $sourceDay    = $request->input('sourceDay');
        $sourcePeriod = $request->input('sourcePeriod');
        $startTime    = $request->input('startTime');
        $endTime      = $request->input('endTime');
        //dd($targetDay,$targetPeriod,$sourceDay,$sourcePeriod);
        // Step 1: Remove existing records for target day and period
        Timetable::where('day', $targetDay)
                 ->where('period', $targetPeriod)
                 ->delete();

        // Step 2: Fetch records from Timetable for the source day and period
        $timetables = Timetable::where('day', $sourceDay)
                                ->where('period', $sourcePeriod)
                                ->get();

        // Prepare a new array for inserting the duplicated records
        $newTimetables = [];
        $timestamp = Carbon::now();
      // dd($targetPeriod,$targetDay);
        foreach ($timetables as $timetable) {
            $newTimetables[] = [
                'period'      => (int)$targetPeriod, // Set the period to targetPeriod
                'day'         => $targetDay,    // Set the day to targetDay
                'class'       => $timetable->class,
                'section'     => $timetable->section,
                'subject'     => $timetable->subject,
                'staff_id'    => $timetable->staff_id,
                'start_time'  => $startTime,
                'end_time'    => $endTime,
                'is_break'    => $timetable->is_break,
                'add_by'      => $timetable->add_by,
                'created_at'  => $timestamp,
                'updated_at'  => $timestamp,
            ];
        }

        // Step 3: Insert all new timetables into the database at once
        if (!empty($newTimetables)) {
            Timetable::insert($newTimetables);
        }

        return response()->json(['message' => 'Timetable records copied and replaced successfully!'], 200);
    }
    
        public function timeTablePage(Request $request, $client)
    {
        return view('dashboard.timetable.time_table_view', compact(['client']));
    }



    public function getBusyTeachers(Request $request, $client)
    {
        try {
            // Retrieve all periods (including breaks) to get the full period range
            $allPeriods = Timetable::select('start_time', 'end_time', 'period', 'is_break')
                ->distinct()
                ->orderBy('period')
                ->get();

            // Retrieve all teachers' timetables, not just the specified teacher
            $allTeachersTimetable = Timetable::with(['teacher','teacherDetail', 'subjectDetail', 'schoolClass'])
                ->orderBy('period')
                ->get();

            // Prepare the days of the week
            $daysOfWeek = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];

            // Create an empty array to hold busy teacher data
            $busyTeachersPeriodWise = [];

            // Loop through all available periods
            foreach ($allPeriods as $period) {
                // Skip periods marked as break (Lunch Break)
                if ($period->is_break) {
                    continue;
                }

                // Initialize the period's busy teacher list
                $periodData = [
                    'period'     => $period->period,
                    'start_time' => $period->start_time,
                    'end_time'   => $period->end_time,
                    'days'       => []
                ];

                // Loop through each day of the week
                foreach ($daysOfWeek as $day) {
                    // Get the list of teachers scheduled to teach during this period on this day
                    $teachersScheduledForPeriod = $allTeachersTimetable->filter(function ($entry) use ($period, $day) {
                        return strtolower($entry->day) === $day && $entry->period == $period->period;
                    });

                    // Initialize the busy teachers list for this day
                    $busyTeachersList = [];

                    // Add each busy teacher to the day's busy teacher list
                    foreach ($teachersScheduledForPeriod as $scheduledTeacher) {
                        $teacher = $scheduledTeacher->teacherDetail;
                        $schoolClass = $scheduledTeacher->schoolClass;
                        $busyTeachersList[] = [
                            'teacher_id'   => $teacher ? $teacher->staff_id : 'N/A',
                            'teacher_name' => $teacher ? getFullName($teacher->first_name, $teacher->middle_name, $teacher->last_name) : '',
                            'class'        => $schoolClass->class_name.'-'.$scheduledTeacher->section
                        ];
                    }

                    // Add the busy teachers for this day under the current period
                    $periodData['days'][$day] = $busyTeachersList;
                }

                // Add this period's data to the busy teachers period-wise array
                $busyTeachersPeriodWise[] = $periodData;
            }

            // Return the list of busy teachers period-wise and day-wise as a JSON response
            return response()->json([
                'busy_teachers_period_wise' => $busyTeachersPeriodWise,
            ]);

        } catch (\Exception $e) {
            // Log the exception message (optional but recommended for debugging)
            \Log::error('Error retrieving busy teachers: ' . $e->getMessage());

            // Return error message
            return response()->json(['message' => 'Error occurred while retrieving busy teachers. Please try again.'], 500);
        }
    }
    
    
    public function timeTablePeriodWise(Request $request, $client)
    {
        return view('dashboard.timetable.timeTablePeriodWise', compact(['client']));
    }
    
      public function getTimeTablePeriodWise(Request $request, $client)
    {
        try {
            // Retrieve all periods (including breaks) to get the full period range
            $allPeriods = Timetable::select('start_time', 'end_time', 'period', 'is_break')
                ->distinct()
                ->orderBy('period')
                ->get();

            // Retrieve all teachers' timetables, not just the specified teacher
            $allTeachersTimetable = Timetable::with(['teacher', 'teacherDetail', 'subjectDetail', 'schoolClass'])
                ->orderBy('period')
                ->get();

            // Create an array to store timetable data organized by class
            $classesWithPeriods = [];

            // Loop through each entry in the timetable
            foreach ($allTeachersTimetable as $entry) {
                $class = $entry->schoolClass;
                $teacher = $entry->teacherDetail;

                $subject =  $entry->subject ? $entry->subjectDetail : null;

                // Ensure the class exists before accessing its name
                if ($class) {
                    $className = $class->class_name . '-' . $entry->section;

                    // Initialize the class entry if not already present
                    if (!isset($classesWithPeriods[$className])) {
                        $classesWithPeriods[$className] = [
                            'class_name' => $className,
                            'periods' => []
                        ];
                    }

                    // Create the period entry for the class
                    $classesWithPeriods[$className]['periods'][$entry->period][] = [
                        'teacher_id' => $teacher ? $teacher->staff_id : 'N/A',
                        'teacher_name' => $teacher ? getFullName($teacher->first_name, $teacher->middle_name, $teacher->last_name) : '',
                        'subject' => $subject ? $subject->subject_name : null
                    ];
                }
            }

            // Return the structured timetable data
            return response()->json([
                'busy_teachers_period_wise' => $allPeriods,
                'classes_with_periods' => array_values($classesWithPeriods), // Convert associative array to numeric index
            ]);

        } catch (\Exception $e) {
            // Log the exception message (optional but recommended for debugging)
            \Log::error('Error retrieving busy teachers: ' . $e->getMessage());

            // Return error message
            return response()->json(['message' => 'Error occurred while retrieving busy teachers. Please try again.'], 500);
        }
    }
    
     public function getTimeTableClassWise(Request $request, $client)
    {
        try {
            // Retrieve all periods (including breaks) to get the full period range
            $allPeriods = Timetable::select('start_time', 'end_time', 'period', 'is_break')
                ->distinct()
                ->orderBy('period')
                ->get();

            // Retrieve all teachers' timetables, not just the specified teacher
            $allTeachersTimetable = Timetable::with(['teacher', 'teacherDetail', 'subjectDetail', 'schoolClass'])
                ->orderBy('period')
                ->get();

            // Retrieve a list of all teachers in the school
            $allTeachers = Staff::where('post','Teacher')->get();

            // Create an array to store timetable data organized by class
            $classesWithPeriods = [];

            // Create an array to store busy teachers for each period
            $busyTeachersPeriodWise = [];

            // Loop through each entry in the timetable
            foreach ($allTeachersTimetable as $entry) {
                $class = $entry->schoolClass;
                $teacher = $entry->teacherDetail;
                $subject = $entry->subject ? $entry->subjectDetail : null;

                // Ensure the class exists before accessing its name
                if ($class) {
                    $className = $class->class_name . '-' . $entry->section;

                    // Initialize the class entry if not already present
                    if (!isset($classesWithPeriods[$className])) {
                        $classesWithPeriods[$className] = [
                            'class_name' => $className,
                            'periods' => []
                        ];
                    }

                    // Create the period entry for the class
                    $classesWithPeriods[$className]['periods'][$entry->period][] = [
                        'teacher_id' => $teacher ? $teacher->staff_id : 'N/A',
                        'teacher_name' => $teacher ? getFullName($teacher->first_name, $teacher->middle_name, $teacher->last_name) : '',
                        'subject' => $subject ? $subject->subject_name : null
                    ];

                    // Track the busy teachers for each period
                    if ($teacher) {
                        if (!isset($busyTeachersPeriodWise[$entry->period])) {
                            $busyTeachersPeriodWise[$entry->period] = [];
                        }
                        $busyTeachersPeriodWise[$entry->period][$teacher->staff_id] = getFullName($teacher->first_name, $teacher->middle_name, $teacher->last_name);
                    }
                }
            }

            // Create an array to store free teachers for each period
            $freeTeachersPeriodWise = [];
            foreach ($allPeriods as $period) {
                $busyTeacherIds = isset($busyTeachersPeriodWise[$period->period]) ? array_keys($busyTeachersPeriodWise[$period->period]) : [];

                $freeTeachers = $allTeachers->filter(function ($teacher) use ($busyTeacherIds) {
                    return !in_array($teacher->staff_id, $busyTeacherIds);
                })->map(function ($teacher) {
                    return getFullName($teacher->first_name, $teacher->middle_name, $teacher->last_name);
                });

                $freeTeachersPeriodWise[$period->period] = $freeTeachers->values()->all();
            }

            // Return the structured timetable data with free teachers
            return response()->json([
                'busy_teachers_period_wise' => $allPeriods,
                'classes_with_periods' => array_values($classesWithPeriods), // Convert associative array to numeric index
                'free_teachers_period_wise' => $freeTeachersPeriodWise
            ]);
        } catch (\Exception $e) {
            // Log the exception message (optional but recommended for debugging)
            \Log::error('Error retrieving busy teachers: ' . $e->getMessage());

            // Return error message
            return response()->json(['message' => 'Error occurred while retrieving busy teachers. Please try again.'], 500);
        }
    }
    
    public function copyMondayToOtherWeekdays(Request $request, $client)
    {
        $mondayTimetables = Timetable::where('day', 'Monday')->get();

        if ($mondayTimetables->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No Monday timetable records found to copy.'
            ], 404);
        }

        $targetDays = ['tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];

        DB::beginTransaction();

        try {
            // Step 1: Delete existing records for the target days
            Timetable::whereIn('day', $targetDays)->delete();

            // Step 2: Copy Monday records for each target day
            foreach ($targetDays as $day) {
                foreach ($mondayTimetables as $timetable) {
                    Timetable::create([
                        'period'     => $timetable->period,
                        'day'        => $day,
                        'class'      => $timetable->class,
                        'section'    => $timetable->section,
                        'subject'    => $timetable->subject,
                        'staff_id'   => $timetable->staff_id,
                        'start_time' => $timetable->start_time,
                        'end_time'   => $timetable->end_time,
                        'add_by'     => $timetable->add_by,
                        'is_break'   => $timetable->is_break,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tuesday to Saturday records deleted and Monday timetable copied successfully.'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the timetable.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
