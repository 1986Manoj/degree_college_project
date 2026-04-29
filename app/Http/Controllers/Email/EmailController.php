<?php

namespace App\Http\Controllers\Email;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;
class EmailController extends Controller
{


    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        // $this->firebaseNotificationService = $firebaseNotificationService;
    }

    public function sendEmail($client)
{

    $to = "manojmadheshiya1986@gmail.com";
    $msg = "HEllo Satish";
    $subject = "Step By Step";
    // send email
    Mail::to($to)->send(new TestMail($msg,$subject));

}
}
