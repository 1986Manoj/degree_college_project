<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WebsiteEnquiry;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Notification\NotificationController;
class WebsiteEnquiryController extends Controller
{
    public function storeWevInquiry(Request $request, $client)
    {
        changeDB($client);
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'gurdian_name' => 'required|string|max:255',
            'contact_no' => 'required|string|max:20',
            'child_name' => 'required|string|max:255',
            'child_class' => 'nullable|string|max:255',
            'message' => 'nullable|string',
        ]);

        // Return validation errors if any
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // Store inquiry
        $inquiry = WebsiteEnquiry::create([
            'gurdian_name' => $request->gurdian_name,
            'contact_no' => $request->contact_no,
            'child_name' => $request->child_name,
            'child_class' => $request->child_class,
            'message' => $request->message,
        ]);
        
          if($inquiry)
        {
           (new NotificationController)->storeAndSendNotificationForInquiry($client,$request->gurdian_name,$request->contact_no,$request->child_name, $request->child_class,$request->message);
        }

        return response()->json([
            'status' => true,
            'message' => 'Inquiry submitted successfully!',
            'data' => $inquiry
        ], 201);
    }
}
