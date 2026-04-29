<?php

namespace App\Http\Controllers\Accounts;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FeeDiscountRequest;
use Illuminate\Support\Facades\Validator;

class DiscountRequestController extends Controller
{
    /**
     * 1. STORE OR UPDATE DISCOUNT REQUEST
     * Handles both new applications and editing existing ones.
     */
    public function storeOrUpdate(Request $request, $client)
    {
        changeDB($client);
        $validator = Validator::make($request->all(), [
            'id'              => 'nullable|exists:fee_discount_requests,id', // Required only for updates
            'roll_no'         => 'required|string',
            'fees_slug'       => 'required|string',
            'actual_fees'     => 'required|numeric',
            'discount_amount' => 'required|numeric|lte:actual_fees', // Validation: Discount <= Actual
            'active_months'   => 'required|array',
            'staff_id'        => 'required|string',
        ], [
            'discount_amount.lte' => 'The discount amount cannot be more than the actual fees.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false, 
                'message' => $validator->errors()->first()
            ], 422);
        }

        // updateOrCreate checks if 'id' exists. 
        // If yes, it updates. If no, it creates a new record.
        $discount = FeeDiscountRequest::updateOrCreate(
            ['id' => $request->id], 
            [
                'roll_no'               => $request->roll_no,
                'fees_slug'             => $request->fees_slug,
                'actual_fees'           => $request->actual_fees,
                'discount_amount'       => $request->discount_amount,
                'reason'                => $request->reason,
                'active_months'         => $request->active_months,
                'requested_by_staff_id' => $request->staff_id,
                // If a request is edited, we reset the status to pending for admin re-approval
                'admin_approved_status' => 'pending', 
                'admin_remark'          => null,
                'admin_approved_date'   => null,
                'session'               => '2026-2027'
            ]
        );

        return response()->json([
            'status' => true, 
            'message' => $request->id ? 'Discount request updated successfully!' : 'Discount request submitted successfully!',
            'data' => $discount
        ], 200);
    }

    /**
     * 2. FETCH STAFF-SPECIFIC REQUESTS
     * Used for the "My Requests" tab in Flutter.
     */
    public function getDiscountRequests(Request $request, $client)
    {
        changeDB($client);
        $session = '2026-2027';
        // 'student' is the relationship defined in your FeeDiscountRequest model
        $requests = FeeDiscountRequest::with('student')
            ->where('session', $session)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $requests
        ], 200);
    }
    
 public function updateDiscountStatus(Request $request, $client)
{
    changeDB($client);
    // 1. Validation
    $validator = Validator::make($request->all(), [
        'id'              => 'required|exists:fee_discount_requests,id',
        'status'          => 'required|in:APPROVED,REJECTED',
        'discount_amount' => 'required|numeric|min:0',
        'admin_remark'    => 'nullable|string|max:500',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false, 
            'message' => $validator->errors()->first()
        ], 422);
    }

    // 2. Find the request
    $discountRequest = FeeDiscountRequest::find($request->id);

    // 3. Safety Check: Ensure Admin doesn't approve more than Actual Fees
    if ($request->status == 'APPROVED' && $request->discount_amount > $discountRequest->actual_fees) {
        return response()->json([
            'status' => false, 
            'message' => 'Approved discount cannot be greater than actual fees (₹' . $discountRequest->actual_fees . ')'
        ], 422);
    }

    // 4. Update the record
    $discountRequest->update([
        'admin_approved_status' => $request->status,
        'discount_amount'       => $request->discount_amount, // Admin override
        'admin_remark'          => $request->admin_remark,
        'admin_approved_date'   => now(),
    ]);

    return response()->json([
        'status'  => true,
        'message' => 'Request has been ' . strtolower($request->status) . ' successfully.',
        'data'    => $discountRequest
    ], 200);
}
}