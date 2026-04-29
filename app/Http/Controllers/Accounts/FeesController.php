<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\StudentAttendance as AppStudentAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Staff;
use App\Models\SubmitFeesReceipt;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\PaymentModeHistory;
use Illuminate\Support\Facades\DB;
class FeesController extends Controller
{


    public function viewFeesSubmittionDetail($client,Request $request)
    {

        $students        = Student::where('class', 'THREE')->get();
        $months          = [4,5,6,7,8,9,10,11,12,1,2,3];
        $feesDetailArray = [];

        foreach($students as $student)
        {

            $monthsFeesDetail  = [];
            foreach($months as $month)
            {
                $feesDetail           = SubmitFeesReceipt::submitFeesForMonth(getCurrentSession(),$month,$student->roll_no);
                $monthsFeesDetail[]   = ['feesDetailForMonth' => $feesDetail ?? null];
            }
            $feesDetailArray[] = [
                'student'       => $student,
                'monthsFees'    => $monthsFeesDetail
            ];

        }
        return view('dashboard.fees.fees_detail',compact(['client','feesDetailArray','months']));
    }

    public function viewFeesSubmittionReport($client,Request $request)
    {


        return view('dashboard.fees.fees_report',compact(['client']));
    }
   public function showFeesSubmittionReport($client, Request $request)
    {
        $data = $request->all();

        // Fetch all relevant receipts within the date range with necessary relationships
        $submitFeesReceipts = SubmitFeesReceipt::with(['feesSetup', 'student'])
            ->whereDate('date_of_submit', '>=', $data['fromDate'])
            ->whereDate('date_of_submit', '<=', $data['toDate'])
            ->where('paid_amount', '<>', 0)
            ->whereHas('student') // Ensure that only records with a non-null student relationship are included
            ->orderBy('id', 'desc') // Order by ID in descending order
            ->get()
            ->groupBy('receipt_no'); // Group by receipt_no for easier processing later

        $receiptsArray = [];

        foreach ($submitFeesReceipts as $receiptNo => $submitFeesList) {

            // Use collection methods to filter feesSetup types
            $sumOfTutionFees = $submitFeesList->filter(function ($item) use($submitFeesList) {
                return  $item->feesSetup ? $item->feesSetup->fees_type === 'TUITION_FEES' : false;
            })->sum('paid_amount');

            $sumOfOtherFees = $submitFeesList->filter(function ($item) {
                return $item->feesSetup ? $item->feesSetup->fees_type != 'TUITION_FEES' : $item->fees_type === 'TRANSPORT';
            })->sum('paid_amount');

             $months = $submitFeesList->filter(function ($item) {
                return $item->for_month;
            })->pluck('for_month')->unique()->values()->all();

            $monthNamesString = collect($months)
            ->map(function($month) {
                // Create a Carbon instance for the first day of the given month and year
                return Carbon::create()->month($month)->format('F'); // 'F' format gives full month name
            })->implode(', ');

            $firstReceipt = $submitFeesList->first();

            $receiptsArray[] = [
                'receipt_no'  => $receiptNo,
                'feesArray'   => $submitFeesList,
                'tutionFees'  => $sumOfTutionFees,
                'otherFees'   => $sumOfOtherFees,
                'dueAmount'   => $submitFeesList->sum('due_amount'),
                'discount'    => $submitFeesList->sum('discount'),
                'student'     => $firstReceipt->student,
                'SubmitDate'  => $firstReceipt->date_of_submit,
                'forMonth'    => $monthNamesString//Carbon::createFromFormat('m', $firstReceipt->for_month)->format('F'),
            ];
        }

        return redirect()->back()->with([
            'fees'       => $receiptsArray,
            'fromDate'   => $data['fromDate'],
            'toDate'     => $data['toDate']
        ]);
    }

    public function deleteFeesReceipt($client,Request $request )
    {

        $data = $request->all();
        // Perform the soft delete operation
        SubmitFeesReceipt::softDeleteByReceiptNo($data['reciptNo']);
        // Redirect back to the previous page
        return back()->with('status', 'Record soft deleted successfully!');

        // return view('dashboard.fees.fees_report',compact(['client']));
    }

        public function getTutionAnOtherFeesOfAllStudent()
    {

        $currentMonthNumber = now()->month;
        $currentSession     = getCurrentSession();
        $students           = Student::where('session', '2024-2025')->get();
        $totalFees          = 0;
        foreach ($students as $student) {
                    $feesSetups                     = getFeesSetupsForStudent($student,$currentSession,$currentMonthNumber);
                    $feesSetupArray                 = $feesSetups->toArray();
                    $feesDetailsOfCurrentMonth      = appendSubmitFeesDetail($feesSetupArray,$student,$currentSession,$currentMonthNumber);

                    foreach ($feesDetailsOfCurrentMonth as $feeDetail) {
                    $totalFees                   = $totalFees + $feeDetail['actual_fees'];
                    }
                }
                return $totalFees;
    }

    public function getTransportFeesOfAllStudent()
    {
        $currentMonthNumber = now()->month;
        $currentSession     = getCurrentSession();
        $students           = Student::where('session', '2024-2025')
                                            ->where('transport','YES')
                                            ->get();
        $totalFees          = 0;
        foreach ($students as $student) {

                    $feesSetupArray  = [];
                    if( $student->transport ==='YES')
                    {
                    $feesSetupArray[]           = getTransportFeesSetup($student,$currentMonthNumber);
                    }

                    $feesDetailsOfCurrentMonth  = appendSubmitFeesDetail($feesSetupArray,$student,$currentSession,$currentMonthNumber);

                    foreach ($feesDetailsOfCurrentMonth as $feeDetail) {
                    $totalFees                   = $totalFees + $feeDetail['actual_fees'];
                    }
                }
        return $totalFees;
    }
    public function printReceipt($client, $id, $roll_no)
    {

        $recieptNo = $id;
        changeDBToBaseClient();
        $school     = School::where('slug','=',$client)->first();
        changeDB($client);

         // Retrieve and aggregate data
         $receiptDetails = SubmitFeesReceipt::select(
            DB::raw('SUM(paid_amount) as total_paid_amount'),
            DB::raw('SUM(due_amount) as total_due_amount'),
            DB::raw('SUM(discount) as total_discount')
        )->where('receipt_no', $recieptNo)->first();
        $student = Student::where('roll_no', $roll_no)->first();
        $submitFeesDetail = SubmitFeesReceipt::where('receipt_no', $recieptNo)->get();
        $paymentHistory   = PaymentModeHistory::where('receipt_no', $recieptNo)->first();
          $feesRecpObj      = SubmitFeesReceipt::where('receipt_no', $recieptNo)->first();

        // Return a view to display the receipt
        return view('dashboard.fees.fees_receipt', [
            'client' => $client,
            'school' => $school,
            'student' => $student,
            'submitFeesDetail' => $submitFeesDetail,
            'totalPaidAmount' => $receiptDetails->total_paid_amount,
            'totalDueAmount' => $receiptDetails->total_due_amount,
            'totalDiscount' => $receiptDetails->total_discount,
            'receipt_no' => $recieptNo,
            'paymentHistory' => $paymentHistory,
            'date_of_submit' => Carbon::parse($feesRecpObj->date_of_submit)->format('d/m/Y'), // Format to dd/mm/yyyyss
        ]);
    }

   public function reverseFees($client, $recepId)
    {
        // Fetch the fee record by ID and delete it
        $deleted = SubmitFeesReceipt::where('receipt_no', $recepId)->delete();

        // Check if the record was deleted successfully
        if ($deleted) {
            return response()->json(['success' => true, 'message' => 'Fees reversed successfully.']);
        } else {
            return response()->json(['Error' => true, 'message' => 'Fees reversal failed. Record not found.'], 404);
        }
    }

    public function submittedFeesRecp(Request $request, $client)
    {

        // Get all request data
        $data = $request->all();

        // Set default date range if fromDate and toDate are not provided
        $fromDate = $data['fromDate'] ?? Carbon::now()->startOfMonth()->format('Y-m-d'); // First day of current month
        $toDate = $data['toDate'] ?? Carbon::now()->format('Y-m-d'); // Today's date

        // Fetch all relevant receipts within the date range with necessary relationships
        $submitFeesReceipts = SubmitFeesReceipt::with(['feesSetup', 'student'])
            ->whereDate('date_of_submit', '>=', $fromDate)
            ->whereDate('date_of_submit', '<=', $toDate)
            ->where('paid_amount', '<>', 0)
            ->whereHas('student') // Only include records with a non-null student relationship
            ->orderBy('date_of_submit', 'desc') // Order by ID in descending order
            ->get()
            ->groupBy('receipt_no'); // Group by receipt_no for easier processing

        // Prepare the response data
        $receiptsArray = [];

        foreach ($submitFeesReceipts as $receiptNo => $submitFeesList) {

            // Calculate sum of tuition fees
            $sumOfTutionFees = $submitFeesList->filter(function ($item) {
                return $item->feesSetup && $item->feesSetup->fees_type === 'TUITION_FEES';
            })->sum('paid_amount');

            // Calculate sum of other fees
            $sumOfOtherFees = $submitFeesList->filter(function ($item) {
                return $item->feesSetup && $item->feesSetup->fees_type != 'TUITION_FEES';
            })->sum('paid_amount');

            // Get unique months and format them as month names
            $months = $submitFeesList->pluck('for_month')->unique()->values()->all();
            $monthNamesString = collect($months)->map(function ($month) {
                return Carbon::create()->month($month)->format('F'); // Full month name
            })->implode(', ');

            $firstReceipt = $submitFeesList->first();

            $receiptsArray[] = [
                'receipt_no'  => $receiptNo,
                'feesArray'   => $submitFeesList,
                'tutionFees'  => $sumOfTutionFees,
                'otherFees'   => $sumOfOtherFees,
                'dueAmount'   => $submitFeesList->sum('due_amount'),
                'discount'    => $submitFeesList->sum('discount'),
                'student'     => $firstReceipt->student,
                'class'       => $firstReceipt->student ? $firstReceipt->student->schoolClass->class_name . '-' . $firstReceipt->student->section : '',
                'name'        => getFullName($firstReceipt->student->first_name, $firstReceipt->student->middle_name, $firstReceipt->student->last_name),
                'SubmitDate'  => Carbon::parse($firstReceipt->date_of_submit)->format('d/m/Y'), // Format date here
                'forMonth'    => $monthNamesString
            ];
        }

        // Return the response as JSON
        return response()->json([
            'fees'     => $receiptsArray,
            'fromDate' => $fromDate,
            'toDate'   => $toDate
        ]);
    }

    public function updateSubmitDate(Request $request, $client, $recepId)
    {
        $request->validate([
            'submit_date' => 'required|date',
        ]);

        // Update all records that match the receipt_no
        $updatedRows = SubmitFeesReceipt::where('receipt_no', $recepId)
            ->update(['date_of_submit' => $request->submit_date]);

        if ($updatedRows) {
            return response()->json(['success' => true, 'message' => 'Submit date updated for all matching records.']);
        } else {
            return response()->json(['success' => false, 'message' => 'No records found with that receipt ID.'], 404);
        }
    }

    // public function submitPrevSessionFees($client, Request $request)
    // {
    //     $data = $request->all();

    //     // Fetch student
    //     $student = Student::where('roll_no', $data['roll_no'])->first();
    //     if (!$student) {
    //         return response()->json(['error' => 'Student not found.'], 404);
    //     }

    //     $recieptNo = getReceiptNo($client);

    //     // Calculate new balance
    //     $paidAmount = $data['paid_amount'];
    //     $discount = $data['discount'] ?? 0;
    //     $newBalance = max(0, $student->previous_session_fees_balance - ($paidAmount + $discount));

    //     $feesRecords = [
    //         'receipt_no' => $recieptNo,
    //         'for_month' => 3,
    //         'roll_no' => $data['roll_no'],
    //         'name' => getFullName($student->first_name, $student->middle_name, $student->last_name),
    //         'fees_type' => "PREV_SESSION_BALANCE_FEES",
    //         'actual_fees' => $student->previous_session_fees_balance,
    //         'fees_submit_status' => "PAID",
    //         'paid_amount' => $paidAmount,
    //         'due_amount' => $newBalance, // Update due amount
    //         'total_pay_now' => $paidAmount,
    //         'date_of_submit' => $data['date_of_submit'] ?? now(),
    //         'submitted_by' => auth()->user()->id,
    //         'discount' => $discount,
    //         'remark' => $data['remark'],
    //         'session' => getCurrentSession(),
    //         'created_at' => now(),
    //         'updated_at' => now(),
    //         'fees_category' => 'PREV_SESSION_BAL_FEES'
    //     ];

    //     DB::beginTransaction();
    //     try {
    //         // Insert fees record
    //         SubmitFeesReceipt::insert($feesRecords);

    //         // Insert payment mode history
    //         PaymentModeHistory::create([
    //             'receipt_no' => $recieptNo,
    //             'payment_mode' => $data['payment_mode'],
    //             'cheque_number' => $data['check_no'] ?? null,
    //             'cheque_issue_date' => $data['cheque_issue_date'] ?? null,
    //             'upi_transaction_number' => $data['transaction_id'] ?? null,
    //             'upi_transaction_datetime' => $data['upi_transaction_datetime'] ?? null,
    //             'amount' => $paidAmount,
    //             'fine' => $data['fine'] ?? 0,
    //             'roll_no' => $data['roll_no'],
    //             'added_by' => auth()->user()->id,
    //             'submitted_by' => $data['submitted_by']
    //         ]);

    //         // Update student's previous session fees balance
    //         $student->update(['previous_session_fees_balance' => $newBalance]);

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Fees submitted successfully.',
    //             'receipt_no' => $recieptNo,
    //             'new_balance' => $newBalance // Send updated balance in response
    //         ], 200);

    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to submit fees.',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

     public function submitPrevSessionFees($client, Request $request)
    {
        try {
        $data = $request->all();
        changeDBToBaseClient();
        $school     = School::where('slug', '=', $client)->first();
        changeDB($client);

        // Fetch student
        $student = Student::where('roll_no', $data['roll_no'])->first();
        if (!$student) {
            return response()->json(['error' => 'Student not found.'], 404);
        }
        $recieptNo = getReceiptNo($client);
        // Calculate new balance
        $paidAmount = $data['paid_amount'];
        $discount = $data['discount'] ?? 0;
        $newBalance = max(0, $student->previous_session_fees_balance - ($paidAmount + $discount));
        $feesRecords = [
            'receipt_no' => $recieptNo,
            'for_month' => 3,
            'roll_no' => $data['roll_no'],
            'name' => getFullName($student->first_name, $student->middle_name, $student->last_name),
            'fees_type' => "PREV_SESSION_BALANCE_FEES",
            'actual_fees' => $student->previous_session_fees_balance,
            'fees_submit_status' => "PAID",
            'paid_amount' => $paidAmount,
            'due_amount' => $newBalance, // Update due amount
            'total_pay_now' => $paidAmount,
            'date_of_submit' => $data['date_of_submit'] ?? now(),
            'submitted_by' => auth()->user()->id,
            'discount' => $discount,
            'remark' => $data['remark'],
            'session' => getCurrentSession(),
            'created_at' => now(),
            'updated_at' => now(),
            'fees_category' => 'PREV_SESSION_BAL_FEES'
        ];

        DB::beginTransaction();
            // Insert fees record
            SubmitFeesReceipt::insert($feesRecords);
            // Insert payment mode history
            PaymentModeHistory::create([
                'receipt_no' => $recieptNo,
                'payment_mode' => $data['payment_mode'],
                'cheque_number' => $data['check_no'] ?? null,
                'cheque_issue_date' => $data['cheque_issue_date'] ?? null,
                'upi_transaction_number' => $data['transaction_id'] ?? null,
                'upi_transaction_datetime' => $data['upi_transaction_datetime'] ?? null,
                'amount' => $paidAmount,
                'fine' => $data['fine'] ?? 0,
                'roll_no' => $data['roll_no'],
                'added_by' => auth()->user()->id,
                'submitted_by' => $data['submitted_by']
            ]);
            // Update student's previous session fees balance
            $student->update(['previous_session_fees_balance' => $newBalance]);
            $paymentHistory   = PaymentModeHistory::where('receipt_no', $recieptNo)->first();
            DB::commit();
            // return response()->json([
            //     'success' => true,
            //     'message' => 'Fees submitted successfully.',
            //     'receipt_no' => $recieptNo,
            //     'new_balance' => $newBalance // Send updated balance in response
            // ], 200);
            return view('dashboard.students.print_prev_session_recp', [
                'client' => $client,
                'school' => $school,
                'student' => $student,
                'submitFeesDetail' => 0,
                'totalPaidAmount' => $paidAmount,
                'totalDueAmount' => $newBalance,
                'totalDiscount' => $discount,
                'receipt_no' => $recieptNo,
                'paymentHistory' => $paymentHistory,
                'remark' => $data['remark'],
                'date_of_submit' => Carbon::parse($data['date_of_submit'] ?? now())->format('d/m/Y'), // Format to dd/mm/yyyyss
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit fees.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
