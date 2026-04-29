<?php

namespace App\Http\Controllers\Notification;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Services\FirebaseNotificationService;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\Notification;
class NotificationController extends Controller
{
    protected $firebaseNotificationService;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        // $this->firebaseNotificationService = $firebaseNotificationService;
    }

    public function sendPushNotification(Request $request, $client)
    {
        $notificationService = new FirebaseNotificationService();
        $response = $notificationService->sendPushNotification("HEllo", "HEllo", "HEllo");
        dd($response); // Display the response
    }

    // Create School Syllabus
    public function showStaffNotification(Request $request, $client)
    {

        $staffs = Staff::where('active_status', 'ACTIVE')->get();
        return view('dashboard.notification.staff_notification', compact(['client', 'staffs']));
    }

    // Update school logo
    public function storeAndSendNotificationForStaff(Request $request, $client)
    {
        try {
            // Validate the request
            $data = $request->validate([
                'staff_id' => 'required|string',
                'title'    => 'required|string',
                'message'  => 'required|string',
                'image'    => 'nullable|image|max:99999999', // Max size in KB
            ]);

            // Switch to the base client database
            changeDBToBaseClient();

            // Find the school by slug
            $school = School::where('slug', $client)->first();

            // Switch back to the client's database
            changeDB($client);

            if (!$school) {
                return response()->json(['message' => 'School not found: ' . $client], 404);
            }

            // Process the image if uploaded
            $picName = null;
            if ($request->hasFile('image')) {
            
                    $notiImage = $request->file('image');
                    $processedImageData = resizeAndCompressImage($notiImage); // Call the helper function
                    $timestamp = now()->format('Ymd_His');
                    // Generate a unique file name based on roll_no
                    $picName = $school->slug . '/noti_image/' . $timestamp . '.' . $notiImage->getClientOriginalExtension();
                   // $outputPath = public_path('storage/' . $picName);

                    // Save the processed image data to the output path
                    file_put_contents('storage/' . $picName, $processedImageData);

                    // Set the pic path in the database
                    $data['image'] = 'storage/' . $picName;
                
            } else {
                $data['image'] = null; // Ensure 'image' is null if not provided
            }

            // Fetch staff details based on staff_id
            $staffMembers = [];
            if ($data['staff_id'] === 'ALL') {
                // Fetch all staff and their corresponding user IDs
                $staffMembers = Staff::with('user')->get();
            } else {
                // Fetch the specified staff member and their corresponding user ID
                $staffMembers = Staff::with('user')->where('id', $data['staff_id'])->get();
            }

            if ($staffMembers->isEmpty()) {
                return response()->json(['message' => 'No staff found for the given ID(s).'], 404);
            }

            // Separate staff_ids and user_ids into arrays
            $staffIds = $staffMembers->pluck('staff_id')->toArray();
            $tokens = $staffMembers->pluck('user.firebase_token')->filter()->toArray(); // Filter removes null values

            // Store the notification
            Notification::create([
                'title'      => $data['title'],
                'message'    => $data['message'],
                'image'      => $data['image'], // Can be null
                'recp_ids'   => $staffIds, // Storing as JSON
                'created_by' => auth()->id(),
            ]);

            // Send notifications using Firebase
            if (!empty($tokens)) {
                $notificationService = new FirebaseNotificationService();
                $response = $notificationService->sendPushNotification(
                    $tokens,
                    $data['title'],
                    $data['message'],
                    $data['image'] ? 'https://www.sniic.in/' . $data['image'] : null
                );
            }

            return response()->json([
                'message' => 'Notification(s) sent successfully.'
            ], 200);
        } catch (\Exception $e) {
            // Log the exception message (optional but recommended for debugging)
            \Log::error('Error updating school logo or sending notifications: ' . $e->getMessage());

            // Return error message
            return response()->json([
                'message' => 'Error occurred while processing the request. Please try again.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    
      // Update school logo
    public function storeAndSendNotificationForInquiry($client, $gurdian_name, $contact_no, $child_name, $child_class, $message)
    {
        try {

            // Switch to the base client database
            changeDBToBaseClient();

            // Find the school by slug
            $school = School::where('slug', $client)->first();

            // Switch back to the client's database
            changeDB($client);

            if (!$school) {
                return response()->json(['message' => 'School not found: ' . $client], 404);
            }

            // Process the image if uploaded
            $picName = null;
            $data    = [];
            $data['image'] = null; // Ensure 'image' is null if not provided

            // Fetch staff details based on staff_id
            $staffMembers = [];
            // Fetch the specified staff member and their corresponding user ID
            $staffMembers = Staff::with('user')->where('post', 'ADMIN')->get();


            if ($staffMembers->isEmpty()) {
                return response()->json(['message' => 'No staff found for the given ID(s).'], 404);
            }

            // Separate staff_ids and user_ids into arrays
            $staffIds = $staffMembers->pluck('staff_id')->toArray();
            $tokens = $staffMembers->pluck('user.firebase_token')->filter()->toArray(); // Filter removes null values

            // Store the notification
            Notification::create([
                'notification_for'  => 'INQUIRY',
                'title'             => "Inquiry",
                'message'           => "New Inquiry Comes in inbox. Gurdian Name: ".$gurdian_name.", Contact No: ".$contact_no.", Child Name: ".$child_name.", Class: ".$child_class ,
                'image'             => $data['image'], // Can be null
                'recp_ids'          => json_encode($staffIds), // Storing as JSON
                'created_by'        => 'SYSTEM',
            ]);

            // Send notifications using Firebase
            if (!empty($tokens)) {
                $notificationService = new FirebaseNotificationService();
                $response = $notificationService->sendPushNotification(
                    $tokens,
                    'INQUIRY',
                    "New Inquiry Comes in inbox. Gurdian Name: ".$gurdian_name.", Contact No: ".$contact_no.", Child Name: ".$child_name.", Class: ".$child_class ,
                    $data['image'] ? 'https://www.sniic.in/' . $data['image'] : null
                );
            }

            return response()->json([
                'message' => 'Notification(s) sent successfully.'
            ], 200);
        } catch (\Exception $e) {
            // Log the exception message (optional but recommended for debugging)
            \Log::error('Error updating school logo or sending notifications: ' . $e->getMessage());

            // Return error message
            return response()->json([
                'message' => 'Error occurred while processing the request. Please try again.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
