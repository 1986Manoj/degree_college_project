<?php

namespace App\Console\Commands;

use App\Models\Student;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Exception;

class UpdateRecords extends Command
{
    protected $signature = 'update-records {dbname}';
    protected $description = 'Update Fees Category Column in Fees Submit Table';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $dbname = $this->argument('dbname');

        try {
            // Switch to the specified client database
            changeDB($dbname);

            // Fetch all students
            $students = Student::all();

            foreach ($students as $student) {
                try {
                    // Calculate balance fees
                    $balanceFees = getStudentBalanceFees($dbname, $student->roll_no);

                    // Update student record
                    $student->update([
                        'previous_session_fees_balance' => $balanceFees ?? 0,
                        'previous_session_active_transport_months' => $student->transport_active_months,
                    ]);

                    // Handle father Aadhar-based user creation
                    // if ($student->father_adhar_no) {
                    //     $user = User::where('aadhar_no', $student->father_adhar_no)->first();
                    //     if (!$user) {
                    //         User::create([
                    //             'name'          => $student->father_name,
                    //             'job_title'     => 'STUDENT',
                    //             'active_status' => 'ACTIVE',
                    //             'email'         => $student->father_email,
                    //             'password'      => Hash::make('98765'),
                    //             'online_status' => 'INACTIVE',
                    //             'aadhar_no'     => $student->father_adhar_no,
                    //         ]);
                    //     }
                    // }
                } catch (Exception $e) {
                    // Log specific student update errors
                    Log::error("Error updating student ID {$student->id}: " . $e->getMessage());
                    $this->error("Failed to update student ID {$student->id}. Check logs for details.");
                }
            }

            // Switch back to the base client database
            changeDBToBaseClient();
            $this->info('Records updated successfully.');

        } catch (Exception $e) {
            // Log general errors
            Log::error("Error updating records: " . $e->getMessage());
            $this->error('An error occurred while updating records. Check logs for details.');
        }
    }
}


// <?php

// namespace App\Console\Commands;

// use App\Models\SubmitFeesReceipt;
// use Illuminate\Console\Command;
// use App\Models\Feessetup;
// use App\Models\Student;
// use App\Models\User;
// use Illuminate\Support\Facades\Hash;
// class UpdateRecords extends Command
// {
//     protected $signature = 'update-records {dbname}';
//     protected $description = 'Update Fees Category Column in Fees Submit Table';
//     public function __construct()
//     {
//         parent::__construct();
//     }

// public function handle()
// {
//     $dbname = $this->argument('dbname');
    
//     // Switch to the specified client database
//     changeDB($dbname);

//     // Fetch all unique father records (with non-null adhar_no and name)
//     $fathers = Student::select('father_adhar_no', 'father_name', 'father_email')
//                       ->whereNotNull('father_adhar_no') // Ensure adhar_no is not null
//                       ->whereNotNull('father_name')    // Ensure name is not null
//                       ->distinct()                    // Get unique records
//                       ->get();

//     // Loop through each father record
//     foreach ($fathers as $father) {
//         // Check if a User already exists for this father_adhar_no
//         $user = User::where('aadhar_no', $father->father_adhar_no)->first();

//         if (!$user) {
//             // Create a new User only if it doesn't already exist
//             User::create([
//                 'name'          => $father->father_name, // Father's name
//                 'job_title'     => 'STUDENT',            // Adjust the role/job title
//                 'active_status' => 'ACTIVE',            // Default active status
//                 'email'         => $father->father_adhar_no . '@gmail.com', // Use provided email or generate one
//                 'password'      => Hash::make('98765'), // Set a default hashed password
//                 'online_status' => 'INACTIVE',          // Default to inactive
//                 'aadhar_no'     => $father->father_adhar_no, // Father's Aadhar number
//             ]);
//         }
//     }

//     // Switch back to the base client database
//     changeDBToBaseClient();

//     // Log or output the success message
//     $this->info('Father user records created successfully.');
// }



// }
