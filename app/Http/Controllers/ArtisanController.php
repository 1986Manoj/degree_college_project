<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use App\Models\School;
use App\Models\Staff;
class ArtisanController extends Controller
{

    protected $redirectTo = '/{client}/dashboard';
    protected $host_client = '';


    public function __construct()
    {
        $this->middleware('guest');
    }

    public function testing(Request $request)
    {

             switch($request->type)
             {
              
                case 'RUN_STAFF_CONFIGURATION_SEEDER' :
                        $school = getCurrentClientName($request->path());
                        changeDB($school);
                        Artisan::call('db:seed StaffConfigrationSeeder');
                    dd(Artisan::output());
                    break;
                case 'RUN_FEES_TYPE_SEEDER' :
                        $school = getCurrentClientName($request->path());
                        changeDB($school);
                        Artisan::call('db:seed FeesTypeConfiguration');
                    dd(Artisan::output());
                        dd(Artisan::output());
                        break;
                case 'CREATE_STAFF_AS_USER' :
                    $school = getCurrentClientName($request->path());
                    changeDB($school);
                    $staffRecords = Staff::where('active_status','ACTIVE')-> whereNotIn('staff_id', User::pluck('staff_id'))->get();
                    foreach ($staffRecords as $staffRecord) {
                        $user                         = new User();
                        $user->staff_id               = $staffRecord->staff_id;
                        $user->name                   = getFullName($staffRecord->first_name,$staffRecord->middle_name,$staffRecord->last_name);
                        $user->email                  = $staffRecord->staff_id.$staffRecord->email;
                        $user->password               = Hash::make('54321');
                        $user->pic                    = $staffRecord->pic;
                        $user->job_title              = $staffRecord->post;
                        $user->active_status          = $staffRecord->active_status;
                        $user->save();
                    }
                    return response()->json(['message' => 'Data copied successfully']);
                dd(Artisan::output());
                break;
                case 'UPDATE_RECORDS':
                    // Call the Artisan command
                    $exitCode = Artisan::call('update-records', [
                        'dbname' => $request->dbName
                    ]);
                    // Optionally, get the output of the command
                    $output = Artisan::output();
                    // Return response
                    return response()->json([
                        'exit_code' => $exitCode,
                        'output' => $output
                    ]);
                    break;
            case 'TEST_DB_CONNECTION':
                $data = \DB::connection('mysql_secondary')->select('SELECT * FROM student');
                dd($data);
                break;
             }

    }

}
