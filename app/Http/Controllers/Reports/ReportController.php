<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\FeeType;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use App\Models\SubmitFeesReceipt;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;
use App\Models\Student;
use Illuminate\Support\Str;
use App\Models\Feessetup;
use App\Models\Stopage;
use App\Exports\UsersExport;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TodayFeesCollectionExport;
use App\Exports\MonthlyFeesCollectionExport;
use App\Exports\CurrentSessionFeesCollectionExport;
use App\Models\Staff;
use App\Exports\ClassWiseExamMarksExport;
use App\Exports\OldStudentReportExport;
use App\Exports\AllStudentReportExport;
use App\Exports\SiblingStudentReportExport;
use App\Exports\TodaySchoolReportExport;
use App\Exports\CustomeFeesReportExport;
use App\Exports\SubmitFeesReportExport;

class ReportController extends Controller
{

    public function downloadTodaySubmitTutionAndOtherFeesReportCSV(Request $request)
    {
        // Fetch records from the database (modify as needed)
       // Get today's date
       $currentDate        = Carbon::today()->toDateString(); // 'Y-m-d' format
       $currentDateForFile = Carbon::today()->format('Ymd');
       $submitFeesReceipts = SubmitFeesReceipt::with(['feesSetup', 'student'])
       ->whereDate('date_of_submit', $currentDate) // Filter by today's date
       ->where('paid_amount', '<>', 0)
       ->whereHas('student') // Ensure that only records with a non-null student relationship are included
       ->orderBy('id', 'desc') // Order by ID in descending order
       ->get()
       ->groupBy('receipt_no'); // Group by receipt_no for easier processing later

       $fileName = "Tution + Other Fees - ".$currentDateForFile.".csv";


        // Define CSV headers
        $headers = [
            'Receipt No',
            'Submit Date',
            'Roll No',
            'For Month',
            'Name',
            'Father Name',
            'Class',
            'Tuition Fees',
            'Other Fees',
            'Due Fees',
            'Discount',
        ];

        // Create a temporary stream for CSV content
        $csvContent = fopen('php://temp', 'r+');

        // Add headers to CSV
        fputcsv($csvContent, $headers);

        // Add records to CSV
        foreach ($submitFeesReceipts as $receiptNo => $submitFeesList) {

            // Use collection methods to filter feesSetup types
            $sumOfTutionFees = $submitFeesList->filter(function ($item) use($submitFeesList) {
                return  $item->feesSetup ? $item->feesSetup->fees_type === 'TUITION_FEES' : false;
            })->sum('paid_amount');

            $sumOfOtherFees = $submitFeesList->filter(function ($item) {
                return $item->feesSetup ? $item->feesSetup->fees_type != 'TUITION_FEES' : $item->fees_type != 'TRANSPORT';
            })->sum('paid_amount');


            $firstReceipt = $submitFeesList->first();

            fputcsv($csvContent, [
                $receiptNo,
                $firstReceipt->date_of_submit,
                $firstReceipt->student->roll_no,
                $this->getFeesSubmitMonths($submitFeesList),//Carbon::createFromFormat('m', $firstReceipt->for_month)->format('F'),
                getFullName($firstReceipt->student->first_name, $firstReceipt->student->middle_name, $firstReceipt->student->last_name), // Assuming you have a method to get the full name
                $firstReceipt->student->father_name,
                $firstReceipt->student->schoolClass->class_name . ' ' .  $firstReceipt->student->section,
                $sumOfTutionFees,
                $sumOfOtherFees,
                $submitFeesList->sum('due_amount'),
                $submitFeesList->sum('discount'),
            ]);
        }

        // Rewind the file pointer to the beginning
        rewind($csvContent);

        // Return the response with the CSV file download
        return Response::stream(
            function () use ($csvContent) {
                // Output the CSV content
                fpassthru($csvContent);
                // Close the resource
                fclose($csvContent);
            },
            200,
            [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ]
        );
    }


    public function downloadTodaySubmitTransportFeesReportCSV(Request $request)
    {
        // Fetch records from the database (modify as needed)
       // Get today's date
       $currentDate        = Carbon::today()->toDateString(); // 'Y-m-d' format
       $currentDateForFile = Carbon::today()->format('Ymd');
       $submitFeesReceipts = SubmitFeesReceipt::with(['feesSetup', 'student'])
       ->whereDate('date_of_submit', $currentDate) // Filter by today's date
       ->where('paid_amount', '<>', 0)
       ->where('fees_type','TRANSPORT')
       ->whereHas('student') // Ensure that only records with a non-null student relationship are included
       ->orderBy('id', 'desc') // Order by ID in descending order
       ->get()
       ->groupBy('receipt_no'); // Group by receipt_no for easier processing later

       $fileName = "Transport Fees - ".$currentDateForFile.".csv";


        // Define CSV headers
        $headers = [
            'Receipt No',
            'Submit Date',
            'Roll No',
            'For Month',
            'Name',
            'Father Name',
            'Class',
            'Transport Fees',
            'Due Fees',
            'Discount',
        ];

        // Create a temporary stream for CSV content
        $csvContent = fopen('php://temp', 'r+');

        // Add headers to CSV
        fputcsv($csvContent, $headers);

        // Add records to CSV
        foreach ($submitFeesReceipts as $receiptNo => $submitFeesList) {

            // Use collection methods to filter feesSetup types


            $sumOfTransportFees = $submitFeesList->filter(function ($item) {
                return  $item->fees_type == 'TRANSPORT';
            })->sum('paid_amount');

            $firstReceipt = $submitFeesList->first();

            fputcsv($csvContent, [
                $receiptNo,
                $firstReceipt->date_of_submit,
                $firstReceipt->student->roll_no,
                $this->getFeesSubmitMonths($submitFeesList),//Carbon::createFromFormat('m', $firstReceipt->for_month)->format('F'),
                getFullName($firstReceipt->student->first_name, $firstReceipt->student->middle_name, $firstReceipt->student->last_name), // Assuming you have a method to get the full name
                $firstReceipt->student->father_name,
                $firstReceipt->student->schoolClass->class_name . ' ' .  $firstReceipt->student->section,
                $sumOfTransportFees,
                $submitFeesList->sum('due_amount'),
                $submitFeesList->sum('discount'),
            ]);
        }

        // Rewind the file pointer to the beginning
        rewind($csvContent);

        // Return the response with the CSV file download
        return Response::stream(
            function () use ($csvContent) {
                // Output the CSV content
                fpassthru($csvContent);
                // Close the resource
                fclose($csvContent);
            },
            200,
            [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ]
        );
    }

    public function downloadCurrentMonthSubmitTutionAndOtherFeesReportCSV(Request $request)
    {
        // Fetch records from the database (modify as needed)
       // Get today's date
       $currentDate        = Carbon::today()->toDateString(); // 'Y-m-d' format
       $currentDateForFile = Carbon::today()->format('Ymd');
       $currentMonthString = Carbon::now()->format('F');
       $currentMonth       = Carbon::now()->month; // Current month in numeric format (1-12)
       $currentYear        = Carbon::now()->year; // Current year in YYYY format

       $submitFeesReceipts = SubmitFeesReceipt::with(['feesSetup', 'student'])
       ->whereMonth('date_of_submit', $currentMonth) // Filter by the current month
       ->whereYear('date_of_submit', $currentYear) // Filter by the current year
       ->where('paid_amount', '<>', 0)
       ->whereHas('student') // Ensure that only records with a non-null student relationship are included
       ->orderBy('id', 'desc') // Order by ID in descending order
       ->get()
       ->groupBy('receipt_no'); // Group by receipt_no for easier processing later

       $fileName = "Tution + Other Fees ({$currentMonthString}) - ".$currentDateForFile.".csv";


        // Define CSV headers
        $headers = [
            'Receipt No',
            'Submit Date',
            'Roll No',
            'For Month',
            'Name',
            'Father Name',
            'Class',
            'Tuition Fees',
            'Other Fees',
            'Due Fees',
            'Discount',
        ];

        // Create a temporary stream for CSV content
        $csvContent = fopen('php://temp', 'r+');

        // Add headers to CSV
        fputcsv($csvContent, $headers);

        // Add records to CSV
        foreach ($submitFeesReceipts as $receiptNo => $submitFeesList) {

            // Use collection methods to filter feesSetup types
            $sumOfTutionFees = $submitFeesList->filter(function ($item) use($submitFeesList) {
                return  $item->feesSetup ? $item->feesSetup->fees_type === 'TUITION_FEES' : false;
            })->sum('paid_amount');

            $sumOfOtherFees = $submitFeesList->filter(function ($item) {
                return $item->feesSetup ? $item->feesSetup->fees_type != 'TUITION_FEES' : $item->fees_type != 'TRANSPORT';
            })->sum('paid_amount');


            $firstReceipt = $submitFeesList->first();

            fputcsv($csvContent, [
                $receiptNo,
                $firstReceipt->date_of_submit,
                $firstReceipt->student->roll_no,
                $this->getFeesSubmitMonths($submitFeesList),//Carbon::createFromFormat('m', $firstReceipt->for_month)->format('F'),
                getFullName($firstReceipt->student->first_name, $firstReceipt->student->middle_name, $firstReceipt->student->last_name), // Assuming you have a method to get the full name
                $firstReceipt->student->father_name,
                $firstReceipt->student->schoolClass->class_name . ' ' .  $firstReceipt->student->section,
                $sumOfTutionFees,
                $sumOfOtherFees,
                $submitFeesList->sum('due_amount'),
                $submitFeesList->sum('discount'),
            ]);
        }

        // Rewind the file pointer to the beginning
        rewind($csvContent);

        // Return the response with the CSV file download
        return Response::stream(
            function () use ($csvContent) {
                // Output the CSV content
                fpassthru($csvContent);
                // Close the resource
                fclose($csvContent);
            },
            200,
            [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ]
        );
    }


    public function downloadCurrentMonthSubmitTransportFeesReportCSV(Request $request)
    {
        // Fetch records from the database (modify as needed)
        $currentDate        = Carbon::today()->toDateString(); // 'Y-m-d' format
        $currentDateForFile = Carbon::today()->format('Ymd');
        $currentMonthString = Carbon::now()->format('F');
        $currentMonth       = Carbon::now()->month; // Current month in numeric format (1-12)
        $currentYear        = Carbon::now()->year; // Current year in YYYY format

       $submitFeesReceipts = SubmitFeesReceipt::with(['feesSetup', 'student'])
       ->whereMonth('date_of_submit', $currentMonth) // Filter by the current month
       ->whereYear('date_of_submit', $currentYear) // Filter by the current year
       ->where('paid_amount', '<>', 0)
       ->where('fees_type','TRANSPORT')
       ->whereHas('student') // Ensure that only records with a non-null student relationship are included
       ->orderBy('id', 'desc') // Order by ID in descending order
       ->get()
       ->groupBy('receipt_no'); // Group by receipt_no for easier processing later

       $fileName = "Transport ({$currentMonthString}) - ".$currentDateForFile.".csv";


        // Define CSV headers
        $headers = [
            'Receipt No',
            'Submit Date',
            'Roll No',
            'For Month',
            'Name',
            'Father Name',
            'Class',
            'Transport Fees',
            'Due Fees',
            'Discount',
        ];

        // Create a temporary stream for CSV content
        $csvContent = fopen('php://temp', 'r+');

        // Add headers to CSV
        fputcsv($csvContent, $headers);

        // Add records to CSV
        foreach ($submitFeesReceipts as $receiptNo => $submitFeesList) {

            // Use collection methods to filter feesSetup types


            $sumOfTransportFees = $submitFeesList->filter(function ($item) {
                return  $item->fees_type == 'TRANSPORT';
            })->sum('paid_amount');

            $firstReceipt = $submitFeesList->first();

            fputcsv($csvContent, [
                $receiptNo,
                $firstReceipt->date_of_submit,
                $firstReceipt->student->roll_no,
                $this->getFeesSubmitMonths($submitFeesList),//Carbon::createFromFormat('m', $firstReceipt->for_month)->format('F'),
                getFullName($firstReceipt->student->first_name, $firstReceipt->student->middle_name, $firstReceipt->student->last_name), // Assuming you have a method to get the full name
                $firstReceipt->student->father_name,
                $firstReceipt->student->schoolClass->class_name . ' ' .  $firstReceipt->student->section,
                $sumOfTransportFees,
                $submitFeesList->sum('due_amount'),
                $submitFeesList->sum('discount'),
            ]);
        }

        // Rewind the file pointer to the beginning
        rewind($csvContent);

        // Return the response with the CSV file download
        return Response::stream(
            function () use ($csvContent) {
                // Output the CSV content
                fpassthru($csvContent);
                // Close the resource
                fclose($csvContent);
            },
            200,
            [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ]
        );
    }
    
    public function getFeesSubmitMonths($submitFeesList)
    {
        $months = $submitFeesList->filter(function ($item) {
            return $item->for_month;
        })->pluck('for_month')->unique()->values()->all();

        $monthNamesString = collect($months)
        ->map(function($month) {
            // Create a Carbon instance for the first day of the given month and year
            return Carbon::create()->month($month)->format('F'); // 'F' format gives full month name
        })->implode(', ');

        return $monthNamesString;
    }
    
     public function feesReport($client)
    {
        $schoolclasses = SchoolClass::where('active_status', 'YES')->get();
        $feesTypes      = FeeType::all();
        $sections      = config('constants.SECTIONS', []);
        return view('dashboard.reports.fees_report', compact(['client', 'schoolclasses','sections', 'feesTypes']));
    }

     public function searchFeesReport(Request $request, $client)
    {
        $data = getSubmitFeesFilterData($request, $client);
    
        return response()->json($data);
    }

        public function searchDemoFeesReport(Request $request, $client)
    {
        changeDB($client);
        // Get search parameters
        $classSlug = $request->input('classSlug');
        $section = $request->input('section');
        $fromDate = $request->input('fromDate') ?? null;
        $toDate = $request->input('toDate') ?? null;
       // $feesType = ['ALL'];//$request->input('feesType');
        $page     =  $request->input('forPage') ?? 'ALL';
        $medium = $request->input('medium') ?? 'ALL';
        $stream = $request->input('stream') ?? 'ALL';
        // Handle feesType
        $feesType = $request->input('feesType', ['ALL']); // default ['ALL']

    // If sent as comma-separated string (from CSV export), convert to array
    if (is_string($feesType)) {
        $feesType = explode(',', $feesType);
    }

    // Ensure feesType array is never empty
    if (empty($feesType)) {
        $feesType = ['ALL'];
    }

        // Start the query from the Student table
        $query = Student::query();
        // $query = Student::withTrashed(); // Include soft deleted records
        // Apply class filter
        if ($classSlug && $classSlug != 'ALL') {
            $query->where('class', $classSlug);
        }

        // Apply section filter
        if ($section && $section != 'ALL') {
            $query->where('section', $section);
        }

        // Apply medium filter
        if ($medium && $medium != 'ALL') {
            $query->where('medium', $medium);
        }
        
           // Apply section filter
        if ($stream && $stream != 'ALL') {
            $query->where('stream', $stream);
        }

        if (count($feesType) === 1 && in_array('TRANSPORT_FEES', $feesType, true)) {
            $query->where('transport', 'YES');
            }

        // Get the results with related fee receipts
         $sequence = ['PLAY_GROUP','NURSERY','KG','LKG', 'UKG', 'ONE', 'TWO', 'THREE', 'FOUR', 'FIVE','SIX','SEVEN','EIGHT','NINE','TEN','ELEVEN','TWELVE'];

        $students = $query
                        ->orderByRaw(
                            "FIELD(class, '" . implode("','", $sequence) . "')"
                        )
                        ->orderBy('student_full_name', 'asc')
                        ->get();
        

        // Initialize totalPaid
        $totalPaid = 0;
        $feesData = [];
        $totalPaidFees = 0;
        $totalDiscount = 0;
        $totalPaybleFees = 0;
        $totalDue = 0;
        foreach ($students as $student) {
            $fees = getStudentFeesByRollNo($student->roll_no,$feesType,$fromDate,$toDate);
            $feesData[] = $fees;
            $totalPaybleFees += $fees['payble'];
            $totalDue    += $fees['due_fees'];
            $totalDiscount += $fees['total_discount'];
            $totalPaidFees += $fees['total_paid'];
        }
        
     

        $defaulters = null;
        if($page == 'Defaulter')
        {
            // Assuming $feesData is the array containing all records
            $defaulters = array_filter($feesData, function($fee) {
                return $fee['status'] === 'Defaulter';
            });
        }

        // Return the result as JSON
        return response()->json([
            'data' => $page == 'Defaulter' ?   $defaulters : $feesData,
            'totalPaid' => formatIndianCurrency($totalPaidFees),
            'totalDueFees' => formatIndianCurrency($totalDue),
            'totalPayble'    => formatIndianCurrency($totalPaybleFees),
            'totalDiscount'    => formatIndianCurrency($totalDiscount)
        ]);
    }


    public function searchDemo2FeesReport(Request $request, $client)
    {
        // Get search parameters
        $classSlug = $request->input('classSlug');
        $section = $request->input('section');
        $fromDate = $request->input('fromDate') ?? null;
        $toDate = $request->input('toDate') ?? null;
       // $feesType = ['ALL'];//$request->input('feesType');
        $page     =  $request->input('forPage') ?? 'ALL';
       
        // Handle feesType
    $feesType = $request->input('feesType', ['ALL']); // default ['ALL']

    // If sent as comma-separated string (from CSV export), convert to array
    if (is_string($feesType)) {
        $feesType = explode(',', $feesType);
    }

    // Ensure feesType array is never empty
    if (empty($feesType)) {
        $feesType = ['ALL'];
    }

        // Start the query from the Student table
        $query = Student::query();
        // $query = Student::withTrashed(); // Include soft deleted records
        // Apply class filter
        if ($classSlug && $classSlug != 'ALL') {
            $query->where('class', $classSlug);
        }

        // Apply section filter
        if ($section && $section != 'ALL') {
            $query->where('section', $section);
        }


        if (count($feesType) === 1 && in_array('TRANSPORT_FEES', $feesType, true)) {
            $query->where('transport', 'YES');
            }

        // Get the results with related fee receipts
         $sequence = ['PLAY_GROUP','NURSERY','KG','LKG', 'UKG', 'ONE', 'TWO', 'THREE', 'FOUR', 'FIVE','SIX','SEVEN','EIGHT','NINE','TEN','ELEVEN','TWELVE'];

        $students = $query
                        ->orderByRaw(
                            "FIELD(class, '" . implode("','", $sequence) . "')"
                        )
                        ->orderBy('student_full_name', 'asc')
                        ->get();
        

        // Initialize totalPaid
        $totalPaid = 0;
        $feesData = [];
        $totalPaidFees = 0;
        $totalDiscount = 0;
        $totalPaybleFees = 0;
        $totalDue = 0;
        foreach ($students as $student) {
            $fees = getStudentFeesByRollNoDemo($student->roll_no,$feesType,$fromDate,$toDate);
            $feesData[] = $fees;
            $totalPaybleFees += $fees['payble'];
            $totalDue    += $fees['due_fees'];
            $totalDiscount += $fees['total_discount'];
            $totalPaidFees += $fees['total_paid'];
        }
        
     

        $defaulters = null;
        if($page == 'Defaulter')
        {
            // Assuming $feesData is the array containing all records
            $defaulters = array_filter($feesData, function($fee) {
                return $fee['status'] === 'Defaulter';
            });
        }

        // Return the result as JSON
        return response()->json([
            'data' => $page == 'Defaulter' ?   $defaulters : $feesData,
            'totalPaid' => formatIndianCurrency($totalPaidFees),
            'totalDueFees' => formatIndianCurrency($totalDue),
            'totalPayble'    => formatIndianCurrency($totalPaybleFees),
            'totalDiscount'    => formatIndianCurrency($totalDiscount)
        ]);
    }
    
    public function getStudentFeesInfo($student, $feesType, $session)
    {
        $academicMonths     = config('constants.ACADEMIC_MONTHS', []);
        $studentStatus      = getStudentFlag($student->admission_date, getCurrentSession());

        $feesSetups = Feessetup::where('session', $session)
            ->whereIn('medium', ['ALL', $student->medium])
            ->whereIn('student_type', ['ALL', $studentStatus])
            ->whereIn('side', ['ALL', $student->side])

            // Conditionally add the feesType filter if it's not 'ALL'
            ->when($feesType !== 'ALL', function ($query) use ($feesType) {
                $query->where('fees_type', $feesType);
            })

            ->where(function ($query) use ($student, $academicMonths) {
                $query->where(function ($q) use ($student, $academicMonths) {
                    foreach ($academicMonths as $month) {
                        $q->orWhereRaw("FIND_IN_SET(?, for_months)", [$month['value']]);
                    }
                })
                    ->where(function ($q) use ($student) {
                        $q->whereRaw("FIND_IN_SET(?, classes)", [$student->class]);
                    });
            })
            ->get()
            ->toArray(); // Convert result to array

        /***************************************/
        if ($student->transport === 'YES' && ($feesType == 'ALL' || $feesType == 'TRANSPORT_FEES')) {
            $stopage               = getTransportFeesSetupForStudent($student);
            $transportActiveMonths = $student->transport_active_months;
            $transportFeesSetup    = createTransportFeesSetup($session, $transportActiveMonths, $stopage); //getTransportFeesSetup($student, $monthValue , $stopage);
            if ($transportFeesSetup) {
                $feesSetups[] = $transportFeesSetup; // Standard PHP array push
            }
        }
        /***************************************/
        $filterArray = $this->filterFeesByCurrentSession($feesSetups);

        $totalPaybleFees   = $this->calculateTotalFeesUntilCurrentMonth($filterArray, $student);
        return $totalPaybleFees;
    }
    
    
    public function getStudentTotalDiscountFees($student, $session)
    {
      
        // Using your model function
        $totalDiscount = SubmitFeesReceipt::sumOfDiscountFeesForCurrentSession($session, $student->roll_no);

        return $totalDiscount;
    }

    function filterFeesByCurrentSession($feesArray)
    {
        // Define the school session as an ordered array (April to March)
        $schoolSessionMonths = [4, 5, 6, 7, 8, 9, 10, 11, 12, 1, 2, 3];

        // Get the current month
        $currentMonth = Carbon::now()->month;

        // Define an empty array to store filtered fees
        $filteredFees = [];

        // Create an array of applicable months up to the current month in the school session
        $applicableMonths = [];
        foreach ($schoolSessionMonths as $month) {
            $applicableMonths[] = $month;
            if ($month == $currentMonth) {
                break; // Stop adding months when we reach the current month
            }
        }

        // Loop through each fee setup
        foreach ($feesArray as $fee) {
            // Split the for_months string into an array of integers
            $forMonths = explode(',', $fee['for_months']);
            $forMonths = array_map('intval', $forMonths);

            // Check if any of the for_months are in the applicable months
            $isFeeApplicable = !empty(array_intersect($forMonths, $applicableMonths));

            // If the fee is applicable, add it to the filtered fees
            if ($isFeeApplicable) {
                $filteredFees[] = $fee;
            }
        }

        // Return the filtered array of fees
        return $filteredFees;
    }

    function calculateTotalFeesUntilCurrentMonth($filterArray, $student, $selectedFeeType = 'ALL')
    {
        // Get the current month
        $currentMonth = Carbon::now()->month;

        // Define the school session months
        $schoolSessionMonths = [4, 5, 6, 7, 8, 9, 10, 11, 12, 1, 2, 3];

        // Initialize an array to store total fees for each fee setup
        $feesTotals = [];
        $totalFeesForAll = 0; // To accumulate total for "All" fees
        $totalFeesForSelected = 0; // To accumulate total for the selected fee type

        // Loop through the filtered fee setups
        foreach ($filterArray as $setup) {
            // Get the fee amount for this setup
            $oneMonthFees = getFees($student, $setup);

            // Create an array for forMonths from 4 to the current month
            $forMonths = [];

            // Check if the current month is greater than or equal to 4
            if ($currentMonth >= 4) {
                // Get the months from 4 to the current month
                $forMonths = range(4, $currentMonth);
            } else {
                // Get the months from 4 to 12 and then from 1 to the current month
                $forMonths = array_merge(range(4, 12), range(1, $currentMonth));
            }

            // Convert the forMonths array to integers (if needed)
            $forMonths = array_map('intval', $forMonths);

            // Split the for_months from the setup into an array
            $validMonths = explode(',', $setup['for_months']);
            $validMonths = array_map('intval', $validMonths);

            // Get the intersection of validMonths and forMonths
            $applicableMonths = array_intersect($validMonths, $forMonths);

            // Calculate total fees for applicable months
            $totalFees = 0;
            foreach ($applicableMonths as $month) {
                // Assuming `oneMonthFees` is the fee for each applicable month
                $totalFees += $oneMonthFees; // Add fee for each applicable month
            }

            // Check if the fee type matches the selected fee type
            if ($selectedFeeType === 'ALL' || $setup['fees_name'] === $selectedFeeType) {
                if ($totalFees > 0) { // Only add setups with fees
                    // Store the total fees for this setup
                    $feesTotals[] = [
                        'fees_setup' => $setup['fees_name'], // or other identifying field
                        'total_fees' => $totalFees,
                    ];

                    // Accumulate totals based on selection
                    if ($selectedFeeType === 'ALL') {
                        $totalFeesForAll += $totalFees;
                    } else {
                        $totalFeesForSelected += $totalFees;
                    }
                }
            }
        }

        // Return the appropriate total based on the selection
        return $selectedFeeType === 'ALL' ? $totalFeesForAll : $totalFeesForSelected;
    }

    public function calculateStudentStatus($student, $monthlyFees, $currentMonth , $forReprt = 'Show')
    {
        // School session months in order (April to March)
        $schoolSessionMonths = [4, 5, 6, 7, 8, 9, 10, 11, 12, 1, 2, 3];

        // Determine the months from April to the current month
        $applicableMonths = [];
        foreach ($schoolSessionMonths as $month) {
            $applicableMonths[] = $month;
            if ($month == $currentMonth) {
                break; // Stop adding months when we reach the current month
            }
        }

        $counter = 0;
        // Check if there are any unpaid months in the applicable months
        foreach ($applicableMonths as $month) {
            $monthKey = $forReprt === 'CSV' ? $month :  strtolower(Carbon::create()->month($month)->format('M')); // e.g., 'apr', 'may'

            // If no fees paid for the month, mark the student as defaulter
            if (empty($monthlyFees[$monthKey])) {
                $counter++;
            }
        }

        if ($counter >= 2)
            return 'Defaulter';
        else
            return 'Regular';
    }


    public function searchFeesReportCSV(Request $request, $client)
    {
     // Get search parameters
        $classSlug = $request->input('classSlug');
        $section = $request->input('section');
        $fromDate = $request->input('fromDate') ?? null;
        $toDate = $request->input('toDate') ?? null;
       // $feesType = ['ALL'];//$request->input('feesType');
        $page     =  $request->input('forPage') ?? 'ALL';
        
        // Handle feesType
    $feesType = $request->input('feesType', ['ALL']); // default ['ALL']

    // If sent as comma-separated string (from CSV export), convert to array
    if (is_string($feesType)) {
        $feesType = explode(',', $feesType);
    }

    // Ensure feesType array is never empty
    if (empty($feesType)) {
        $feesType = ['ALL'];
    }

        // Start the query from the Student table
        $query = Student::query();
        // $query = Student::withTrashed(); // Include soft deleted records
        // Apply class filter
        if ($classSlug && $classSlug != 'ALL') {
            $query->where('class', $classSlug);
        }

        // Apply section filter
        if ($section && $section != 'ALL') {
            $query->where('section', $section);
        }


        if (count($feesType) === 1 && in_array('TRANSPORT_FEES', $feesType, true)) {
            $query->where('transport', 'YES');
            }

        // Get the results with related fee receipts
       $sequence = ['PLAY_GROUP','NURSERY','KG','LKG', 'UKG', 'ONE', 'TWO', 'THREE', 'FOUR', 'FIVE','SIX','SEVEN','EIGHT','NINE','TEN','ELEVEN','TWELVE'];

        $students = $query
                        ->orderByRaw(
                            "FIELD(class, '" . implode("','", $sequence) . "')"
                        )
                        ->orderBy('student_full_name', 'asc')
                        ->get();
        

        // Initialize totalPaid
        $totalPaid = 0;
        $feesData = [];
        $totalPaidFees = 0;
        $totalDiscount = 0;
        $totalPaybleFees = 0;
        $totalDue = 0;
        foreach ($students as $student) {
            $fees = getStudentFeesByRollNo($student->roll_no,$feesType,$fromDate,$toDate);
            $feesData[] = $fees;
            $totalPaybleFees += $fees['payble'];
            $totalDue    += $fees['due_fees'];
            $totalDiscount += $fees['total_discount'];
            $totalPaidFees += $fees['total_paid'];
        }
      
            
            // Create CSV headers
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=fees_report.csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        // Callback to generate the CSV
        $callback = function () use ($feesData) {
            $file = fopen('php://output', 'w');

            // Add headers
            fputcsv($file, [
                'Roll No',
                'Name',
                'Contact',
                'Father Name',
                'Address',
                'Class',
                'April',
                'May',
                'June',
                'July',
                'August',
                'September',
                'October',
                'November',
                'December',
                'January',
                'February',
                'March',
                'Total Payble',
                'Total Paid',
                'Total Discount',
                'Due Fees',
                'status'
            ]);

            // Add the data
            foreach ($feesData as $row) {

            // safety check
            if (!$row) continue;
        
            fputcsv($file, [
                $row['roll_no'],
                $row['name'],
                $row['contact'],
                $row['father_name'],
                $row['address'],
                $row['class'],
        
                // MONTHLY TOTALS (FIXED)
                $row['monthly_paid_total']['apr'] ?? 0,
                $row['monthly_paid_total']['may'] ?? 0,
                $row['monthly_paid_total']['jun'] ?? 0,
                $row['monthly_paid_total']['jul'] ?? 0,
                $row['monthly_paid_total']['aug'] ?? 0,
                $row['monthly_paid_total']['sep'] ?? 0,
                $row['monthly_paid_total']['oct'] ?? 0,
                $row['monthly_paid_total']['nov'] ?? 0,
                $row['monthly_paid_total']['dec'] ?? 0,
                $row['monthly_paid_total']['jan'] ?? 0,
                $row['monthly_paid_total']['feb'] ?? 0,
                $row['monthly_paid_total']['mar'] ?? 0,
                $row['payble'],
                $row['total_paid'],
                $row['total_discount'],
                $row['due_fees'],
                $row['status'],
            ]);
        }

            fclose($file);
        };

        // Return the CSV as a stream download
        return response()->stream($callback, 200, $headers);

    }

    public function feesDefaulterReport($client)
    {
        $schoolclasses = SchoolClass::where('active_status', 'YES')->get();
        $feesTypes     = FeeType::all();
        return view('dashboard.reports.fees_defaulter_report', compact(['client', 'schoolclasses', 'feesTypes']));
    }

    public function getSingleStudentFeesInfo($student , $feesType='ALL')
    {

            $totalPaid = 0;
            // Initialize the monthly fees array for the student, including details
            $monthlyFees = [
                'jan' => [],
                'feb' => [],
                'mar' => [],
                'apr' => [],
                'may' => [],
                'jun' => [],
                'jul' => [],
                'aug' => [],
                'sep' => [],
                'oct' => [],
                'nov' => [],
                'dec' => []
            ];

            $studentTotalPaid = 0; // Track total paid by individual student

            // Loop through the student's fee receipts and aggregate by month with details
            foreach ($student->feesReceipts as $receipt) {
                // Sum the total paid for the student
                $studentTotalPaid += $receipt->paid_amount;

                // Create a detailed entry for this receipt
                $receiptDetails = [
                    'paid_amount' => $receipt->paid_amount,
                    'fees_category' => $receipt->feesSetup ? $receipt->feesSetup->fees_name : convertToTitleCase($receipt->fees_category),
                    'date_of_submit' => Carbon::parse($receipt->date_of_submit)->format('d/m/Y') // Format the date
                ];

                // Add this receipt detail to the correct month
                switch ($receipt->for_month) {
                    case 1:
                        $monthlyFees['jan'][] = $receiptDetails;
                        break;
                    case 2:
                        $monthlyFees['feb'][] = $receiptDetails;
                        break;
                    case 3:
                        $monthlyFees['mar'][] = $receiptDetails;
                        break;
                    case 4:
                        $monthlyFees['apr'][] = $receiptDetails;
                        break;
                    case 5:
                        $monthlyFees['may'][] = $receiptDetails;
                        break;
                    case 6:
                        $monthlyFees['jun'][] = $receiptDetails;
                        break;
                    case 7:
                        $monthlyFees['jul'][] = $receiptDetails;
                        break;
                    case 8:
                        $monthlyFees['aug'][] = $receiptDetails;
                        break;
                    case 9:
                        $monthlyFees['sep'][] = $receiptDetails;
                        break;
                    case 10:
                        $monthlyFees['oct'][] = $receiptDetails;
                        break;
                    case 11:
                        $monthlyFees['nov'][] = $receiptDetails;
                        break;
                    case 12:
                        $monthlyFees['dec'][] = $receiptDetails;
                        break;
                }
            }

            // Add to the global total paid
            $totalPaid += $studentTotalPaid;
            $totalPaybleFees         = $this->getStudentFeesInfo($student, $feesType, getCurrentSession());
            $totalBalance            = $totalPaybleFees - $totalPaid;
            $currentMonth            = Carbon::now()->month;
            // Prepare the data for the DataTable with detailed breakdown for each month
            $feesData = [
                'roll_no'    => $student->roll_no,
                'name'       => getFullName($student->first_name, $student->middle_name, $student->last_name),
                'contact'    => $student->father_contact,
                'father_name' => $student->father_name,
                'address'    => $student->address,
                'class'      => $student->schoolClass ? $student->schoolClass->class_name . '-' . $student->section : '',
                'jan'        => $monthlyFees['jan'], // January details
                'feb'        => $monthlyFees['feb'], // February details
                'mar'        => $monthlyFees['mar'], // March details
                'apr'        => $monthlyFees['apr'], // April details
                'may'        => $monthlyFees['may'], // May details
                'jun'        => $monthlyFees['jun'], // June details
                'jul'        => $monthlyFees['jul'], // July details
                'aug'        => $monthlyFees['aug'], // August details
                'sep'        => $monthlyFees['sep'], // September details
                'oct'        => $monthlyFees['oct'], // October details
                'nov'        => $monthlyFees['nov'], // November details
                'dec'        => $monthlyFees['dec'], // December details
                'total_paid' => $studentTotalPaid, // Total paid by student
                'due_fees'   => $totalBalance,
                'status'     =>  ($feesType =='ALL' || $feesType == 'TUITION_FEES') ? $this->calculateStudentStatus($student, $monthlyFees, $currentMonth) : '', // Add status
            ];
        return $feesData;
    }
    
     public function siblingReport($client)
    {
        $schoolclasses = SchoolClass::where('active_status', 'YES')->get();
        return view('dashboard.reports.sibling_report', compact(['client', 'schoolclasses']));
    }


    public function siblingStudents(Request $request)
    {
        $session = getCurrentSession();
        // Fetch students and filter by class and section if provided
        $students = Student::query()
            ->when($request->classSlug != 'ALL', function ($query) use ($request) {
                $query->where('class_slug', $request->classSlug);
            })
            ->when($request->section != 'ALL', function ($query) use ($request) {
                $query->where('section', $request->section);
            })
            ->whereNotNull('father_adhar_no') // Exclude records where 'father_adhar_no' is null
            ->whereNotIn('father_adhar_no', ['N/A', 'NOT PROVIDED', 'NA']) // Exclude records where 'father_adhar_no' is null
            ->where('session',$session)
            ->get();

        // Group by father_adhar_no
        $studentsGroupedByFather = $students->groupBy('father_adhar_no');

        // Filter out individual students (keep only sibling groups)
        $siblingGroups = $studentsGroupedByFather->filter(function ($siblings) {
            return $siblings->count() > 1;
        })->map(function ($siblings) {
            // Format each sibling in the group if necessary
            return $siblings->map(function ($student) {
                $student->schollClass = $student->schoolClass->class_name;
                $student->name = getFullName($student->first_name, $student->middle_name, $student->last_name);
                return $student;
            });
        });

        // Return only sibling groups in JSON format
        return response()->json([
            'siblingGroups' => $siblingGroups
        ]);
    }

    public function changeSiblingGroup(Request $request, $client)
    {
        // Validate the incoming request to ensure roll_no is present
        $request->validate([
            'roll_no' => 'required|string',
            'group'   => 'required|string',
        ]);

        // Find the student by roll_no
        $student = Student::where('roll_no', $request->roll_no)->first();

        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }

        // Get the father Aadhar No of the found student
        $fatherAadharNo = $student->father_adhar_no;

        // Update the selected student to be in the "SIBLING" group
        $student->group = $request->group;
        $student->save(); // Save changes to the student

        // // Update all other siblings with the same father Aadhar No to "GENERAL"
        // Student::where('father_adhar_no', $fatherAadharNo)
        //     ->where('id', '!=', $student->id) // Exclude the current student
        //     ->update(['group' => 'GENERAL']);

        return response()->json(['message' => 'Sibling group updated successfully!'], 200);
    }
    
        public function studentCustomeListPage(Request $request, $client)
    {
        $schoolclasses = SchoolClass::all();
        $sessions      = config('constants.SESSIONS', []);
        $mediums       = config('constants.MEDIUM', []);
        $sides         = config('constants.SIDE', []);
        $groups        = config('constants.GROUP', []);
        $states        = config('constants.STATES', []);
        $yesnooptions  = config('constants.YES_NO_OPTION', []);
        $genders       = config('constants.GENDER', []);
        $religions     = config('constants.RELIGION', []);
        $bloodgroups   = config('constants.BLOOD_GROUP', []);
        $categories    = config('constants.CATEGORY', []);
        $sections      = config('constants.SECTIONS', []);
        $routes        = Stopage::uniqueRoutes();
        $studentColumns =  config('constants.STUDENT', []);

        return view('dashboard.reports.custome_student_report', compact([
            'client',
            'schoolclasses',
            'sessions',
            'mediums',
            'sides',
            'groups',
            'states',
            'yesnooptions',
            'genders',
            'religions',
            'bloodgroups',
            'categories',
            'sections',
            'routes',
            'studentColumns'
        ]));
    }

    public function studentCustomeList(Request $request, $client)
    {

        $class          = $request->get('classSlug');
        $section        = $request->get('section');
        $group          = $request->get('group');
        $gender         = $request->get('gender');
        $category       = $request->get('category');
        $side           = $request->get('side');
        $medium         = $request->get('medium');
        // Get the selected columns from the request
        $selectedColumns = $request->input('columns', []);
        // If no columns are selected, return a default set
        if (empty($selectedColumns)) {
            $selectedColumns = ['roll_no', 'first_name', 'last_name', 'class', 'section', 'gender', 'category']; // Default columns
        }

        $sortedStudents = $this->getStudentCustomeListFilter($class, $section, $group, $gender, $category, $side, $medium, $selectedColumns);

        // Returning JSON response for AJAX call
        return response()->json($sortedStudents);
    }

    public function getStudentCustomeListFilter($classSlug, $section, $group = 'ALL', $gender = 'ALL', $category = 'ALL', $side = 'ALL', $medium = 'ALL', $selectedColumns)
    {
        $classSlugArray = getClassSequence(); // Custom order for class slugs

        // Get the column names from the STUDENT constant (ensuring proper sequence)
        $studentColumns = array_column(config('constants.STUDENT'), 'value');
        // Validate selected columns against allowed columns
        $selectedColumns = array_intersect($selectedColumns, $studentColumns);

        $query = Student::select(array_merge($selectedColumns, ['first_name', 'middle_name', 'last_name']));

        if ($classSlug && $classSlug !== 'ALL') {
            $query->where('class', $classSlug);
        }

        if ($section && $section !== 'ALL') {
            $query->where('section', $section);
        }

        if ($group && $group !== 'ALL') {
            $query->where('group', $group);
        }

        if ($gender && $gender !== 'ALL') {
            $query->where('gender', $gender);
        }

        if ($category && $category !== 'ALL') {
            $query->where('category', $category);
        }

        if ($side && $side !== 'ALL') {
            $query->where('side', $side);
        }

        if ($medium && $medium !== 'ALL') {
            $query->where('medium', $medium);
        }

        // Fetch students
        $students = $query->get();

        // Sorting students by class (using classSlugArray order), then by section, and finally by name
        $sortedStudents = $students->sort(function ($a, $b) use ($classSlugArray) {
            // Compare class order based on the custom array order
            $classComparison = array_search($a->class, $classSlugArray) <=> array_search($b->class, $classSlugArray);

            // If classes are the same, compare by section
            if ($classComparison === 0) {
                $sectionComparison = strcmp($a->section, $b->section);

                // If sections are also the same, compare by full name
                if ($sectionComparison === 0) {
                    $nameA = trim($a->first_name . ' ' . ($a->middle_name ?? '') . ' ' . $a->last_name);
                    $nameB = trim($b->first_name . ' ' . ($b->middle_name ?? '') . ' ' . $b->last_name);
                    return strcmp($nameA, $nameB);
                }

                return $sectionComparison;
            }

            return $classComparison;
        })->values(); // Reset keys to get a clean, ordered array

        // Ensure columns are returned in the exact order of $studentColumns
        $formattedStudents = $sortedStudents->map(function ($student) use ($selectedColumns) {
            $orderedData = [];

            foreach ($selectedColumns as $column) {
                if ($column === 'student_full_name') {
                    $orderedData[$column] = $student->full_name;
                } elseif ($column === 'class') {
                    $orderedData[$column] = $student->schoolClass->class_name ? $student->schoolClass->class_name : '';
                } elseif ($column === 'dob') {
                    $orderedData[$column] = Carbon::parse($student->dob)->format('d/m/Y'); // Format DOB
                } else {
                    $orderedData[$column] = $student->$column ?? null; // Maintain sequence & avoid missing columns
                }
            }

            return $orderedData;
        });

        return $formattedStudents;
    }
    public function exportCustomeStudents(Request $request, $client)
    {
        // Fetch selected columns from the request
        $selectedColumns = array_filter(explode(',', $request->input('columns', '')));

        // If no columns are selected, return an error response
        if (empty($selectedColumns)) {
            return response()->json(['error' => 'No columns selected'], 400);
        }

        // Fetch students based on filters (already populated from another method)
        $sortedStudents = $this->getStudentCustomeListFilter(
            $request->input('classSlug'),
            $request->input('section'),
            'ALL',
            $request->get('gender'),
            $request->get('category'),
            $request->get('side'),
            $request->get('medium'),
            $selectedColumns
        );

        // Generate filename with the current date
        $fileName = generateSortForm(getSchoolName($client)) . '-Students-' . Carbon::now()->format('dmY') . '.csv';

        // Define CSV headers
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        // Open a callback to write the CSV file
        $callback = function () use ($sortedStudents, $selectedColumns) {
            $file = fopen('php://output', 'w');

            // Write the CSV header row dynamically
            fputcsv($file, $selectedColumns);

            // Write each student's selected data
            foreach ($sortedStudents as $student) {
                $row = [];
                foreach ($selectedColumns as $column) {
                    $row[] = $student[$column] ?? ''; // Fetch column dynamically, fallback to empty if not found
                }
                fputcsv($file, $row);
            }

            fclose($file);
        };

        // Return the streamed response
        return Response::stream($callback, 200, $headers);
    }
    
        // Show Report in Blade View
    public function showReport($client)
    {
        // Fetch users belonging to the specific client
        $users = User::all();

        // Pass data to the view
        return view('reports.users', compact('users', 'client'));
    }

    // Export Report to Excel
    public function exportReport($client)
    {
        return Excel::download(new UsersExport($client), "{$client}_users.xlsx");
    }
    
        // Export Report to Excel For TodayFees Collection
    public function exportTodayFeesCollectionReport($client)
    {
        return Excel::download(new TodayFeesCollectionExport($client), "{$client}_users.xlsx");
    }

    // Show Report in Blade View
    public function reportManager($client)
    {
        // Pass data to the view
        return view('dashboard.reports.report_manager', compact('client'));
    }
    
    // Export Report to Excel For MonthlyFees Collection
     public function exportMonthlyFeesCollectionReport($client)
     {
         return Excel::download(new MonthlyFeesCollectionExport($client), "{$client}_monthly_fees_coll.xlsx");
     }
     
         // Export Report to Excel For CurrentSession Collection
    public function exportcurrentSessionFeesCollectionReport($client)
    {
        return Excel::download(new CurrentSessionFeesCollectionExport($client), "{$client}_current_session_fees_coll.xlsx");
    }
    
    public function deletedStaff($client)
    {
        $staffs = Staff::onlyTrashed()
            ->orderBy('deleted_at', 'desc') // Sort by deleted date
            ->get()
            ->map(function ($staff) {
                $staff->deleted_at_formatted = \Carbon\Carbon::parse($staff->deleted_at)->format('d/m/Y');
                return $staff;
            });

        return view('dashboard.reports.deleted_staff', compact('client', 'staffs'));
    }
    
     // Export Report to Excel For CurrentSession Collection
    public function exportStudentMarksReport(Request $request,$client)
    {
        $class = $request->get('class');
        $section = $request->get('section');
        $exam = $request->get('exam');
        $session = $request->get('session');

        return Excel::download(new ClassWiseExamMarksExport($client, $class, $section, $exam, $session), "{$client}_student_marks_report.xlsx");
    }
    
       // Export Report to Excel For CurrentSession Collection
    public function newStudentReport(Request $request,$client)
    {
     
        return Excel::download(new NewStudentReportExport($client), "{$client}_new_student_report.xlsx");
    }

       // Export Report to Excel For CurrentSession Collection
    public function oldStudentReport(Request $request,$client)
    {
     
        return Excel::download(new OldStudentReportExport($client), "{$client}_old_student_report.xlsx");
    }

       // Export Report to Excel For CurrentSession Collection
    public function allStudentReport(Request $request,$client)
    {
     
        return Excel::download(new AllStudentReportExport($client), "{$client}_all_student_report.xlsx");
    }

       // Export Report to Excel For CurrentSession Collection
    public function siblingStudentReport(Request $request,$client)
    {
     
        return Excel::download(new SiblingStudentReportExport($client), "{$client}_all_student_report.xlsx");
    }
    
    // Export Report to Excel Totday Dashboard Report
    public function exportTodaySchoolReport($client)
    {
        return Excel::download(new TodaySchoolReportExport($client), "{$client}_today_school_report_export.xlsx");
    }
    
    public function customizeFeesReport($client)
    {
        $schoolclasses = SchoolClass::where('active_status', 'YES')->get();
        $feesTypes      = FeeType::all();
        $sections      = config('constants.SECTIONS', []);
        return view('dashboard.reports.fees.customize_fees_report', compact(['client', 'schoolclasses', 'feesTypes','sections']));
    }
     public function customizeDemoFeesReport($client)
    {
        $schoolclasses = SchoolClass::where('active_status', 'YES')->get();
        $feesTypes      = FeeType::all();
        $sections      = config('constants.SECTIONS', []);
        return view('dashboard.reports.fees.demo_customize_fees_report', compact(['client', 'schoolclasses', 'feesTypes','sections']));
    }
    
        // Export Report to Excel Totday Dashboard Report
    public function exporCustomeFeesReport(Request $request, $client)
    {
        return Excel::download(new CustomeFeesReportExport($request,$client), "{$client}_custome_fees_report_export.xlsx");
    }
    
            // Export Report to Excel Totday Dashboard Report
    public function exporSubmitFeesReport(Request $request, $client)
    {
        return Excel::download(new SubmitFeesReportExport($request,$client), "{$client}_submit_fees_report_export.xlsx");
    }
    
    
  public function studentTransportAttendanceReport($client)
    {
        $schoolclasses = SchoolClass::where('active_status', 'YES')->get();
        $feesTypes      = FeeType::all();
        $sections      = config('constants.SECTIONS', []);
        return view('dashboard.reports.attendance.student_transport_attendance_report', compact(['client', 'schoolclasses', 'feesTypes','sections']));
    }
   
public function getStudentFeeLedger(Request $request, $client)
{
    // 1. Switch Database context
    changeDB($client);

    // 2. Locate the student
    $student = Student::where('roll_no', $request->input('roll_no'))->first();

    if ($student) {
        // 3. Extract parameters for the helper function
        // We provide defaults (like current year) in case they aren't in the request
        $session  = $request->input('session', getCurrentSession()); 
        $fromDate = $request->input('fromDate');
        $toDate   = $request->input('toDate');
        $feesType = $request->input('fees_type', ['ALL']); // Expecting an array
     
        
        // 4. Call the helper method
        $feeInfo = getStudentFeesByRollNo($request->input('roll_no'),$feesType,$fromDate,$toDate);
        // 5. Return a successful response
        return response()->json([
            'status' => 'success',
            'logo' => getSchoolLogo($client),
            'data'   => [
                'student' => $student,
                'ledger'  => $feeInfo
            ]
        ], 200);
    }

    // 6. Handle student not found
    return response()->json([
        'status'  => 'error',
        'message' => 'Student record not found.'
    ], 404);
}
}


