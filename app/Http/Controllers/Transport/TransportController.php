<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use Illuminate\Support\Facades\File;
use App\Models\Staff;
use App\Models\User;
use App\Models\StaffConfiguration;
use App\Models\Stopage;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response;
use App\Models\InventoryTransaction;
use App\Models\SubmitFeesReceipt;
use App\Models\DailyVehicleMeterUpdate;

class TransportController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

public function showMainPanel($client)
{
    // 1. Fetch stoppages with vehicle joins
    $allStopages = Stopage::select('stopages.*', 'vehicles.id as vehicle_id', 'vehicles.route as vehicle_route', 'vehicles.vehicle_no as vehicle_no')
        ->leftJoin(DB::raw('(SELECT id, route, vehicle_no FROM vehicles) AS vehicles'), function($join) {
            $join->on(DB::raw("FIND_IN_SET(stopages.route, vehicles.route)"), '>', DB::raw("'0'"));
        })
        ->orderBy('stopages.route')
        ->orderBy('stopages.distance')
        ->get();

    $drivers = Staff::where('post', 'DRIVER')->get();

    // 2. Fetch routes grouped and sorted by creation date
    $routes = Stopage::select('route', 'session', \DB::raw('MAX(created_at) as last_created'))
        ->groupBy('route', 'session')
        ->orderBy('last_created', 'desc')
        ->get()
        ->toArray();

    $vehicles = Vehicle::all();

    // --- FIX START: Define default variables for the View ---
    $selectedStopages = collect(); // Returns an empty collection so loops don't crash
    $selectedRout     = null;      // No route is selected on first load
    // --- FIX END ---

    return view('dashboard.transport.transport_main_panel', compact(
        'client', 
        'routes', 
        'allStopages', 
        'drivers', 
        'vehicles', 
        'selectedStopages', 
        'selectedRout'
    ));
}

public function addRoutes(Request $request, $client)
{
    $request->validate([
        'route' => 'required|string',
        'session' => 'required|string', // Ensure session is passed from form
        'dynamic_fields.*.id' => 'nullable|exists:stopages,id',
        'dynamic_fields.*.stopage_name' => 'required|string',
        'dynamic_fields.*.distance' => 'required|numeric',
        'dynamic_fields.*.charges' => 'required|string',
        'dynamic_fields.*.time' => 'required|string',
    ]);

    $routeName = $request->input('route');
    $session = $request->input('session');
    $dynamicFields = $request->input('dynamic_fields');

    foreach ($dynamicFields as $field) {
        if (isset($field['id'])) {
            // Update existing stoppage
            Stopage::where('id', $field['id'])->update([
                'route'        => $routeName,
                'session'      => $session, // Keep session synced
                'slug'         => \Str::slug($routeName . '-' . $session . '-' . $field['stopage_name']),
                'stopage_name' => $field['stopage_name'],
                'distance'     => $field['distance'],
                'time'         => $field['time'],
                'charges'      => $field['charges'],
            ]);
        } else {
            // Create new stoppage
            Stopage::create([
                'route'        => $routeName,
                'session'      => $session,
                'slug'         => \Str::slug($routeName . '-' . $session . '-' . $field['stopage_name']),
                'stopage_name' => $field['stopage_name'],
                'time'         => $field['time'],
                'distance'     => $field['distance'],
                'charges'      => $field['charges'],
            ]);
        }
    }

    return redirect()->route('showMainPanel', ['client' => $client])
                     ->with('success', 'Route data processed successfully.');
}

  public function updateRoute(Request $request, $client, $slug, $session)
{
    // Capture session from request (passed from your edit link)
    // $session = $request->query('session');
    
    // Filter by BOTH route name and session
    $query = Stopage::where('route', $slug);
 
    if ($session) {
        $query->where('session', $session);
    }
    
    $selectedStopages = $query->orderBy('distance')->get();

    // Fetch master data for the sidebar/panel
    $routes = Stopage::select('route', 'session', \DB::raw('MAX(created_at) as last_created'))
        ->groupBy('route', 'session')
        ->orderBy('last_created', 'desc')
        ->get()
        ->toArray();

    $allStopages = Stopage::orderBy('route')->orderBy('distance')->get();
    $drivers = Staff::where('post', 'DRIVER')->get();
    $vehicles = Vehicle::all();
    $selectedRout = $slug;

    return view('dashboard.transport.transport_main_panel', compact(
        'client', 'routes', 'selectedStopages', 'selectedRout', 'allStopages', 'drivers', 'vehicles'
    ));
}

    
    public function addVehicle(Request $request,$client)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'vehicle_no'    => 'required|string|max:255',
            'vehicle_type'  => 'required|string|max:255',
            'vehicle_owner' => 'required|string|max:255',
            'seat_capacity' => 'nullable|string|max:255',
            'driver'        => 'nullable|string|max:255',
            'conductor'     => 'nullable|string|max:255',
            'remark'        => 'nullable|string|max:255',
            'route'         => 'array',
        ]);

        // If validation fails, return errors as JSON
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422); // HTTP status code 422: Unprocessable Entity
        }

        // Get the validated data
        $data = $validator->validated();

        // Handle 'route' field, convert array to comma-separated string
        if (!empty($data['route'])) {
            $data['route'] = implode(',', $data['route']);
        }

        // Save the vehicle to the database
        Vehicle::create($data);

        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Vehicle added successfully!'
        ], 200); // HTTP status code 200: OK
    }

    public function updateVehicle(Request $request)
    {

        try{
        $validator = Validator::make($request->all(), [
            'vehicle_id'      => 'required|string|max:255',
            'vehicle_no'      => 'required|string|max:255',
            'vehicle_type'    => 'required|string|max:255',
            'vehicle_owner'   => 'required|string|max:255',
            'seat_capacity'   => 'nullable|string|max:255',
            'driver'          => 'nullable|string|max:255',
            'conductor'       => 'nullable|string|max:255',
            'remark'          => 'nullable|string|max:255',
            'route'           => 'array',
        ]);

            // If validation fails, return errors as JSON
            if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422); // HTTP status code 422: Unprocessable Entity
        }

        // Get the validated data
        $data = $validator->validated();
        $data['route'] = implode(',', $data['route']);

        // Find the vehicle by its vehicle number
        $vehicle = Vehicle::where('id', $data['vehicle_id'])->first();

        if ($vehicle) {
            // Update the vehicle with the new data
            $vehicle->update($data);
                    // Return success response
            return response()->json([
                'success' => true,
                'message' => 'Vehicle update successfully!'
            ], 200); // HTTP status code 200: OK
        } else {
            return response()->json([
                'success' => false,
                'errors' => 'Something went wrong.'
            ], 200); // HTTP status code 422: Unprocessable Entity
        }
    } catch (\Exception $e) {
        // Handle validation errors
        $errors = $e->getMessage();

        // Return validation errors as JSON response
        return response()->json([
            'success' => false,
            'errors' => $errors
        ], 200); // 422 Unprocessable Entity
    }

    }


      public function getStoppage($client, $slug)
    {
        // If slug is blank, return an empty list
        if ($slug === '') {
            return response()->json([]);
        }

        // Fetch stopages based on the selected route
        $stopages = Stopage::where('route', $slug)->get();
        $vehicles = Vehicle::whereRaw(
                        "FIND_IN_SET(?, `route`)",
                        [$slug]
                    )->get();
        $result   = ['stopages'=>$stopages, 'vehicles' => $vehicles];

        // Return stopages and their pick locations as JSON
        return response()->json($result);
    }

    public function showVehicles(Request $request, $client)
    {
        $vehicles     = Vehicle::all();
        $response = ['data' => $vehicles];
        // Return transformed data as JSON
        return response()->json($response);
    }
      public function transportEnableStudent(Request $request, $client)
    {
        $vehicles     = Vehicle::all();
        $uniqueRoutes = Stopage::uniqueRoutes();
        $schoolclasses = SchoolClass::all();
        return view('dashboard.transport.transport_enable_students', compact(['client','vehicles','uniqueRoutes','schoolclasses']));
    }

    public function fetchtransportEnableStudentRecords(Request $request, $client)
    {

        $routeID        = $request->input('routeID');
        $vehicleID      = $request->input('vehicleID');
        $class          = $request->input('class');
        $studentRecords = $this->fetchtransportEnableStudents($routeID, $vehicleID, $class);
        $transportExp   = $this->getTransportExpences();
        $totalPaid      = $studentRecords['total_paid'];

        if($transportExp)
        {
        $profitPer      = (($totalPaid -  $transportExp)/$transportExp)*100;
        }
        else
        {
            $profitPer = 0;
        }
        // $currentSession  = getCurrentSession();
        // $submitTransportFees = SubmitFeesReceipt::where('session', $currentSession)
        //                         ->where('fees_type','TRANSPORT')
        //                         ->sum('paid_amount');

        $response       = [
            'data'              => $studentRecords['results'],
            'total_paid_amount' => formatIndianCurrency($totalPaid),
            'total_due_amount'  => formatIndianCurrency($studentRecords['total_due_amount']),
            'duePer'            => number_format($studentRecords['duePer'],2),
            'paidPer'           => number_format($studentRecords['paidPer'],2),
            'totalExpences'     => formatIndianCurrency($transportExp),
            'profitPer'         => number_format($profitPer,2)
        ];
        return response()->json($response);
    }

    public function fetchtransportEnableStudents($routeID = 'ALL', $vehicleID = 'ALL' , $class = 'ALL')
    {
        // Start with the base query to fetch students who are in the current session and use transport
        $query = Student::withTrashed() // Include soft-deleted students
                    ->where('session', getCurrentSession())
                    ->where('transport', 'YES');

        // Apply filtering based on routeID if it's not 'ALL'
        if ($routeID !== 'ALL') {
            $query->where('route', $routeID);
        }

        // Apply filtering based on vehicleID if it's not 'ALL'
        if ($vehicleID !== 'ALL') {
            $query->where('alloted_vehicle', $vehicleID);
        }

        // Apply filtering based on vehicleID if it's not 'ALL'
        if ($class !== 'ALL') {
            $query->where('class', $class);
        }

        // Execute the query and get the students
        $students = $query->get();

        // Initialize totals
        $totalPaidFees  = 0;
        $totalDueFees   = 0;

        // Process each student record
        $studentRecords = $students->map(function ($student) use (&$totalPaidFees, &$totalDueFees) {
            $transportFees  = $student->stopage ? $student->stopage->charges : 0;
            $trasportResult = checkFeesStatus($student->roll_no, 'TRANSPORT', $transportFees, $student->transport_active_months);
            $fullName       = $student ? getFullName($student->first_name, $student->middle_name, $student->last_name) : '';

            // Update totals
            $totalPaidFees += $trasportResult['paid_amount'] ? $trasportResult['paid_amount'] : 0;
            $totalDueFees  += $trasportResult['due_amount'] ? $trasportResult['due_amount'] : 0;

            return [
                'roll_no'                 => $student->roll_no,
                'full_name'               => $fullName,
                'father_name'             => $student->father_name,
                'class'                   => $student->schoolClass->class_name . ' ' . $student->section,
                'contact_no'              => $student->father_contact,
                'address'                 => $student->address,
                'pick_station'            => $student->transport_pick_location,
                'route'                   => $student->route,
                'transport_active_months' => getActiveMonths($student->transport_active_months),
                'monthly_fees'            => $transportFees,
                'alloted_vehicle'         => $student->alloted_vehicle,
                'driver'                  => $student->vehicle ? ($student->vehicle->driverdetail ? getFullName($student->vehicle->driverdetail->first_name, $student->vehicle->driverdetail->middle_name, $student->vehicle->driverdetail->last_name) : '') : '',
                'paid_months'             => $trasportResult['paid_months'] ? $trasportResult['paid_months'] : '',
                'remaining_months'        => $trasportResult['remaining_months'] ? $trasportResult['remaining_months'] : '',
                'paid_amount'             => $trasportResult['paid_amount'] ? $trasportResult['paid_amount'] : 0,
                'due_amount'              => $trasportResult['due_amount'] ? $trasportResult['due_amount'] : 0,
                'status'                  => $trasportResult['status'] ? $trasportResult['status'] : 0,
                'paidFeesDetail'          => count($trasportResult['paidFees'])!=0 ?  $trasportResult['paidFees'] : []
            ];
        });

        // Calculate totals
        $totalAmount = $totalPaidFees + $totalDueFees;
        $paidPer     = $totalAmount ? ($totalPaidFees * 100) / $totalAmount : 0; // Avoid division by zero
        $duePer      = $totalAmount ? ($totalDueFees * 100) / $totalAmount : 0; // Avoid division by zero

        // Return results
        return [
            'results' => $studentRecords,
            'total_paid' => $totalPaidFees,
            'total_due_amount' => $totalDueFees,
            'paidPer' => $paidPer,
            'duePer' => $duePer
        ];
    }

    public function exportTransport(Request $request, $client)
    {
        // Generate filename with the current date
        $fileName = generateSortForm(getSchoolName($client)) . '-Transport-' . Carbon::now()->format('dmY') . '.csv';

        // Define CSV headers
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        // Initialize totals for due and paid fees
        $totalPaidFees = 0;
        $totalDueFees = 0;

        // Define the columns for the CSV
        $columns = [
            'Sr.No.',
            'Roll No.',
            'Name',
            'Class',
            'Father Name',
            'Contact No.',
            'Address',
            'Pick Station',
            'Route',
            'Vehicle No.',
            'Driver',
            'Monthly Fees',
            'Apr',
            'May',
            'Jun',
            'Jul',
            'Aug',
            'Sep',
            'Oct',
            'Nov',
            'Dec',
            'Jan',
            'Feb',
            'Mar',
            // 'Active Months',
            // 'Paid Months',
            // 'Due Months',
            'Submit Fees',
            'Balance Fees',
            'Status',
        ];
        $routeID        = $request->input('routeID');
        $vehicleID      = $request->input('vehicleID');
        $class          = $request->input('class');
        // Fetch data to export
        $transportFees = $this->fetchtransportEnableStudents($routeID, $vehicleID, $class);
        $results       = $transportFees['results'];

        // Open a callback to write the CSV file
        $callback = function () use (&$results, &$columns, &$totalPaidFees, &$totalDueFees) {
            $file = fopen('php://output', 'w');

            // Write column headers to CSV
            fputcsv($file, $columns);

            // Write each student record to the CSV
            $srNo = 1; // To maintain serial number
            foreach ($results as $result) {
                // Add up total paid and due fees
                $totalPaidFees += $result['paid_amount'];
                $totalDueFees += $result['due_amount'];

                // Write each student's data to the CSV
                fputcsv($file, [
                    $srNo++, // Increment serial number
                    $result['roll_no'],
                    $result['full_name'],
                    $result['class'],
                    $result['father_name'],
                    $result['contact_no'],
                    $result['address'],
                    $result['pick_station'],
                    $result['route'],
                    $result['alloted_vehicle'],
                    $result['driver'],
                    $result['monthly_fees'],
                    // $result['transport_active_months'],
                    is_array($result['paidFeesDetail']) && isset($result['paidFeesDetail'][4]) ? $result['paidFeesDetail'][4] : '0',
                    is_array($result['paidFeesDetail']) && isset($result['paidFeesDetail'][5]) ? $result['paidFeesDetail'][5] : '0',
                    is_array($result['paidFeesDetail']) && isset($result['paidFeesDetail'][6]) ? $result['paidFeesDetail'][6] : '0',
                    is_array($result['paidFeesDetail']) && isset($result['paidFeesDetail'][7]) ? $result['paidFeesDetail'][7] : '0',
                    is_array($result['paidFeesDetail']) && isset($result['paidFeesDetail'][8]) ? $result['paidFeesDetail'][8] : '0',
                    is_array($result['paidFeesDetail']) && isset($result['paidFeesDetail'][9]) ? $result['paidFeesDetail'][9] : '0',
                    is_array($result['paidFeesDetail']) && isset($result['paidFeesDetail'][10]) ? $result['paidFeesDetail'][10] : '0',
                    is_array($result['paidFeesDetail']) && isset($result['paidFeesDetail'][11]) ? $result['paidFeesDetail'][11] : '0',
                    is_array($result['paidFeesDetail']) && isset($result['paidFeesDetail'][12]) ? $result['paidFeesDetail'][12] : '0',
                    is_array($result['paidFeesDetail']) && isset($result['paidFeesDetail'][1]) ? $result['paidFeesDetail'][1] : '0',
                    is_array($result['paidFeesDetail']) && isset($result['paidFeesDetail'][2]) ? $result['paidFeesDetail'][2] : '0',
                    is_array($result['paidFeesDetail']) && isset($result['paidFeesDetail'][3]) ? $result['paidFeesDetail'][3] : '0',
                    // $result['remaining_months'],
                    $result['paid_amount'],
                    $result['due_amount'],
                    $result['status'],
                ]);
            }

            // Add an empty row for spacing before the totals
            fputcsv($file, array_fill(0, count($columns), ''));

            // Header for the totals summary (aligned with the appropriate columns)
            fputcsv($file, [
                '', // Empty for Sr.No.
                '', // Empty for Roll No.
                '', // Empty for Name
                '', // Empty for Class
                '', // Empty for Father Name
                '', // Empty for Contact No.
                '', // Empty for Address
                '', // Empty for Pick Station
                '', // Empty for Route
                '', // Empty for Vehicle No.
                '', // Empty for Driver
                '', // Empty for Monthly Fees
                '', // Empty for Apr
                '', // Empty for May
                '', // Empty for Jun
                '', // Empty for Jul
                '', // Empty for Aug
                '', // Empty for Sep
                '', // Empty for Oct
                '', // Empty for Nov
                '', // Empty for Dec
                '', // Empty for Jan
                '', // Empty for Feb
                'Summary Totals:', // Label in the Due Months column
                'Total Paid Fees', // Submit Fees column
                'Total Due Fees',  // Balance Fees column
                '', // Empty for Status
            ]);

            // Write totals to CSV under appropriate columns
            fputcsv($file, [
                '',  // Empty for Sr.No.
                '',  // Empty for Roll No.
                '',  // Empty for Name
                '',  // Empty for Class
                '',  // Empty for Father Name
                '',  // Empty for Contact No.
                '',  // Empty for Address
                '',  // Empty for Pick Station
                '',  // Empty for Route
                '',  // Empty for Vehicle No.
                '',  // Empty for Driver
                '',  // Empty for Monthly Fees
                '',  // Empty for Active Months
                '', // Empty for Apr
                '', // Empty for May
                '', // Empty for Jun
                '', // Empty for Jul
                '', // Empty for Aug
                '', // Empty for Sep
                '', // Empty for Oct
                '', // Empty for Nov
                '', // Empty for Dec
                '', // Empty for Jan
                '', // Empty for Feb
                $totalPaidFees,  // Total Paid Fees in the "Submit Fees" column
                $totalDueFees,   // Total Due Fees in the "Balance Fees" column
                ''   // Empty for Status
            ]);

            fclose($file);
        };

        // Return the streamed response
        return Response::stream($callback, 200, $headers);
    }

    public function getTransportExpences()
    {
        $query = InventoryTransaction::where('category_id',13)->where('session', getCurrentSession());
        $results = $query->select(
            DB::raw('COALESCE(reference_no, id) AS grouped_reference'),
            DB::raw('MAX(CASE WHEN reference_no IS NULL THEN bill ELSE 0 END) AS bill'),
            DB::raw('SUM(paid_amount) AS total_paid_amount'),
            DB::raw('MAX(CASE WHEN reference_no IS NULL THEN bill ELSE 0 END) - SUM(paid_amount) AS remaining_amount')
        )
            ->groupBy(DB::raw('COALESCE(reference_no, id)'))
            ->get();

        // Calculate total expense based on the 'bill' field in the results
        $totalExpence = $results->sum('bill');

        return $totalExpence;
    }
    
    public function driverList($client)
    {

        $staffs = Staff::where('post','Driver')->get();

        return view('dashboard.transport.staff_master_view', compact(
            [
                'client',
                'staffs'
            ]));
    }
    
public function storeDailyVehicleMeterUpdate(Request $request, $client)
{
    changeDB($client);

    // 1. Validation se curr_fuel_reading hata diya gaya hai
    $validator = Validator::make($request->all(), [        'vehicle_no' => 'required|string|max:50',
        'curr_km_reading' => 'required|numeric|min:0',
        'pic' => 'nullable|image|mimes:jpg,jpeg,png',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors(),
        ], 422);
    }

    $data = $validator->validated();
    $userId = $request->created_by ?? 1; // App se bheja gaya staffId use karein
    $today = now()->toDateString();

    /** 🔍 Check if record exists for today */
    $todayRecord = DailyVehicleMeterUpdate::where('vehicle_no', $data['vehicle_no'])
        ->whereDate('datetime', $today)
        ->first();

    /** 📷 Handle image */
    $picPath = null;
    if ($request->hasFile('pic')) {
        $file = $request->file('pic');
        $fileName = $data['vehicle_no'].'_'.now()->format('Ymd_His').'.'.$file->getClientOriginalExtension();
        $picPath = uploadClientFile($client, 'transport', $file, $fileName);
    }

    /** 🟢 FIRST ENTRY → OPENING (Morning) */
    if (!$todayRecord) {
        $record = DailyVehicleMeterUpdate::create([
            'vehicle_no' => $data['vehicle_no'],
            'opening_km_reading' => $data['curr_km_reading'],
            // Fuel reading aur average ke fields yahan se hata diye gaye hain
            'opening_meter_pic' => $picPath,
            'datetime' => now(),
            'created_by' => $userId
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Opening meter recorded successfully',
            'data' => $record
        ], 200);
    }

    /** 🔵 SECOND ENTRY → CLOSING (Evening) */
    // Sirf total distance calculate hoga reports ke liye
    $distance = $data['curr_km_reading'] - $todayRecord->opening_km_reading;

    $todayRecord->update([
        'closing_km_reading' => $data['curr_km_reading'],
        'closing_meter_pic' => $picPath,
        // Average aur Consumption calculation poori tarah hata di gayi hai
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Closing meter recorded successfully. Distance: ' . $distance . ' KM',
        'data' => $todayRecord
    ], 200);
}
    
    function getVehicle(Request $request,$client)
    {
        changeDB($client);
        $vehicles = Vehicle::all(); // Get all vehicles

        return response()->json([
            'status' => 'success',
            'data' => $vehicles
        ], 200);
    }
    
public function storeDailyVehicleFuelEntry(Request $request, $client)
{
    changeDB($client);

    $validator = Validator::make($request->all(), [
        'vehicle_no' => 'required|string|max:50',
        'fuel_filled' => 'required|numeric|min:0.1',
        'fuel_rate' => 'required|numeric|min:0.1',
        'km_reading_at_fill' => 'required|numeric|min:0', // Naya field
        'fuel_fill_mtr_reading_pic' => 'required|image|mimes:jpg,jpeg,png',
        'fuel_filled_recpt_pic' => 'required|image|mimes:jpg,jpeg,png',
        'created_by' => 'required'
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
    }

    $data = $validator->validated();
    $today = now()->toDateString();

    // 1. Aaj ki opening entry honi chahiye
    $todayRecord = DailyVehicleMeterUpdate::where('vehicle_no', $data['vehicle_no'])
        ->whereDate('datetime', $today)
        ->first();

    if (!$todayRecord) {
        return response()->json(['status' => 'error', 'message' => 'Please update opening meter reading first'], 404);
    }

    // 2. Pichhli refilling wali entry dhundhein (Accurate Average ke liye)
    $lastFuelEntry = DailyVehicleMeterUpdate::where('vehicle_no', $data['vehicle_no'])
        ->where('is_fuel_fielled_today', 'YES')
        ->where('id', '<', $todayRecord->id)
        ->orderBy('id', 'desc')
        ->first();

    $calculatedAverage = null;
    if ($lastFuelEntry && isset($lastFuelEntry->km_reading_at_fill)) {
        $distanceTravelled = $data['km_reading_at_fill'] - $lastFuelEntry->km_reading_at_fill;
        if ($distanceTravelled > 0) {
            $calculatedAverage = round($distanceTravelled / $data['fuel_filled'], 2);
        }
    }

    // 3. Photos upload karein
    $meterPath = uploadClientFile($client, 'transport', $request->file('fuel_fill_mtr_reading_pic'), 'mtr_'.time().'.jpg');
    $receiptPath = uploadClientFile($client, 'transport', $request->file('fuel_filled_recpt_pic'), 'rcp_'.time().'.jpg');

    // 4. Record update karein
    $todayRecord->update([
        'fuel_filled' => $data['fuel_filled'], // Liters
        'fuel_rate_per_ltr' => $data['fuel_rate'],
        'km_reading_at_fill' => $data['km_reading_at_fill'], // Important for next time
        'fuel_fill_mtr_reading_pic' => $meterPath,
        'fuel_filled_recpt_pic' => $receiptPath,
        'is_fuel_fielled_today' => 'YES',
        'average' => $calculatedAverage, // Accurate average based on distance since last fill
        'updated_at' => now(),
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Fuel entry recorded. Calculated Average: ' . ($calculatedAverage ?? 'Pending next fill'),
        'data' => $todayRecord
    ], 200);
}

   public function getVehicleStutus(Request $request,$client)
    {
      
        $vehicles = Vehicle::all(); // Get all vehicles
        return view('dashboard.transport.vehicle_status', compact(
            [
                'client',
                'vehicles'
            ]));
    }


public function getVehicleDetails(Request $request, $client)
{
    $vehicleNo = $request->vehicle_no;
    $baseURL = config('constants.BASE_URL');

    $details = DailyVehicleMeterUpdate::where('vehicle_no', $vehicleNo)
        ->orderBy('datetime', 'desc')
        ->get()
        ->map(function ($item) use($baseURL){
            $item->formatted_datetime = Carbon::parse($item->datetime)
                ->format('m/d/Y h:i A');
                
            $item->opening_meter_url            = $baseURL.$item->opening_meter_pic;

            $item->closing_meter_url            = $baseURL.$item->closing_meter_pic;
            
            $item->fuel_fill_mtr_reading_pic_url    = $baseURL.$item->fuel_fill_mtr_reading_pic;
            
            $item->fuel_filled_recpt_pic_url        = $baseURL.$item->fuel_filled_recpt_pic;
            
            return $item;
        });

    if ($details->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'No data found'
        ]);
    }

    return response()->json([
        'status' => true,
        'data' => $details
    ]);
}


public function duplicateRoute(Request $request, $client)
{
    $request->validate([
        'old_route_name' => 'required',
        'old_session'    => 'required', // Validate source session
        'new_session'    => 'required'
    ]);

    // 1. Get stoppages belonging to the specific Route AND specific Source Session
    $sourceStoppages = Stopage::where('route', $request->old_route_name)
                              ->where('session', $request->old_session)
                              ->get();

    if ($sourceStoppages->isEmpty()) {
        return back()->with('error', "No stoppages found for {$request->old_route_name} in session {$request->old_session}.");
    }

    $createdCount = 0;
    $skippedCount = 0;

    foreach ($sourceStoppages as $stoppage) {
        // Check if this stoppage already exists in the TARGET session
        $exists = Stopage::where('route', $stoppage->route)
                        ->where('session', $request->new_session)
                        ->where('stopage_name', $stoppage->stopage_name)
                        ->exists();

        if (!$exists) {
            $newStoppage = $stoppage->replicate();
            $newStoppage->session = $request->new_session;
            // Create a unique slug including the new session
            $newStoppage->slug = \Str::slug($stoppage->route . '-' . $request->new_session . '-' . $stoppage->stopage_name);
            $newStoppage->save();
            $createdCount++;
        } else {
            $skippedCount++;
        }
    }

    $message = "Duplicated $createdCount records from {$request->old_session} to {$request->new_session}.";
    if($skippedCount > 0) $message .= " ($skippedCount already existed).";

    return back()->with('success', $message);
}


     public function getAllStopage(Request $request, $client)
    {
        changeDB($client);
        // If slug is blank, return an empty list


        // Fetch stopages based on the selected route
        $stopages = Stopage::where('session',getCurrentSession())->get();
        $vehicles = Vehicle::all();
        $result   = ['stopages'=>$stopages, 'vehicles' => $vehicles];

        // Return stopages and their pick locations as JSON
        return response()->json($result);
    }



}
