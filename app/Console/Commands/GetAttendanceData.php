<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\EmpAttendance;
use App\Models\School;
use Carbon\Carbon;

class GetAttendanceData extends Command
{
    // Command signature for running from the command line
    protected $signature = 'attendance:get';

    // Command description
    protected $description = 'Call the attendance API every 5 minutes and store the data if not already exists';

    public function __construct()
    {
        parent::__construct();
    }

    // public function handle()
    // {
    //     // Make the API request using Laravel's HTTP client
    //     $response = Http::get('http://3.86.62.235:8080/school_samadhan/getAttendance.php');

    //     // Check if the response is successful
    //     if ($response->successful()) {
    //         $data = $response->json(); // Get the response body as an array

    //         // Loop through the API response and store the data in the database
    //         foreach ($data as $attendance) {
    //             $empid          = $attendance['employee_id'];
    //             $attendanceDate = Carbon::parse($attendance['attendance_date']['date'])->format('Y-m-d H:i:s'); // Format date
    //             $deviceid       = $attendance['device_id'];
    //             changeDBToBaseClient();
    //             $school         = School::where('biomatric_device_id','=', $deviceid)->first();

    //             if ($school) {

    //                 changeDB($school->slug);
    //                 // Check if the record with the same empid and time already exists
    //                 $existingRecord = EmpAttendance::where('empid', $empid)
    //                     ->where('time', $attendanceDate)
    //                     ->first();

    //                 // If no record exists, insert a new one
    //                 if (!$existingRecord) {
    //                     EmpAttendance::create([
    //                         'empid' => $empid,
    //                         'time' => $attendanceDate,
    //                         'verify_mode' => 'manual', // Default or add logic to set this field
    //                         'inout' => 'in', // Default or add logic to set this field
    //                         'event' => 'attendance', // Default or set based on your logic
    //                         'note' => 'N/A', // Default or add logic for note
    //                         'add_by' => 'System', // Or any logic for who added the entry
    //                     ]);
    //                     $this->info("Record for empid $empid at $attendanceDate has been saved.");
    //                 } else {
    //                     $this->info("Record for empid $empid at $attendanceDate already exists. Skipping.");
    //                 }
    //             } else {
    //                 $this->info("School is not present");
    //             }
    //         }
    //     } else {
    //         $this->error('Failed to call API: ' . $response->status());
    //     }
    // }
    
    public function handle()
{
    \Log::info('Attendance API call started.');

    try {
        $response = Http::get('http://3.86.62.235:8080/school_samadhan/getAttendance.php');

        if ($response->successful()) {
            \Log::info('API called successfully: ' . $response->body());
        } else {
            \Log::error('Failed to call API: ' . $response->status());
        }
    } catch (\Exception $e) {
        \Log::error('Error occurred: ' . $e->getMessage());
    }

    \Log::info('Attendance API call finished.');
}

}
