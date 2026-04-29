<?php
namespace App\Services;
use Google_Client;
use Google_Service_AndroidPublisher;
use Google_Service_Auth_OAuth2;
use Google_Service_CloudIdentity;
use Illuminate\Support\Facades\Http;

class FirebaseNotificationService
{
    private $googleClient;

    public function __construct()
    {

        // Load the service account credentials
        $this->googleClient = new Google_Client();
        $this->googleClient->setAuthConfig(storage_path('app/firebase/school-mantraa-firebase-adminsdk-kopmq-5fad82394e.json'));
        $this->googleClient->addScope('https://www.googleapis.com/auth/cloud-platform');
        $this->googleClient->useApplicationDefaultCredentials();

    }

    public function getAccessToken()
    {
        try {
            // Get the OAuth access token using the Service Account
            $accessToken = $this->googleClient->fetchAccessTokenWithAssertion();
            return $accessToken['access_token'];

        } catch (\Exception $e) {
            echo 'Error getting access token: ' . $e->getMessage();
            exit;
        }
    }



    public function sendPushNotification($deviceTokens, $title, $message, $image = null)
    {
        // Get the OAuth access token
        $accessToken = $this->getAccessToken();

        $notificationTemplate = [];
        if($image)
        {
            // Prepare the notification template
            $notificationTemplate = [
                "notification" => [
                    "title" => $title,
                    "body"  => $message,
                    "image" => $image, // Optional image URL
                ],
            ];
        }
        else
        {
            // Prepare the notification template
            $notificationTemplate = [
                "notification" => [
                    "title" => $title,
                    "body"  => $message
                ],
            ];
        }


        // Initialize an array for responses
        $responses = [];

        // Loop through each device token and send the notification
        foreach ($deviceTokens as $token) {
            $notificationData = [
                "message" => array_merge($notificationTemplate, [
                    "token" => $token,
                ]),
            ];

            // Send the push notification using HTTP v1 API
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$accessToken}",
                'Content-Type'  => 'application/json',
            ])->post('https://fcm.googleapis.com/v1/projects/school-mantraa/messages:send', $notificationData);

            // Collect the response for debugging or tracking
            $responses[] = $response->json();
        }

        return $responses;
    }

}
