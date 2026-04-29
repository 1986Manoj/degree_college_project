<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Staff;

class LoginController extends Controller
{

    protected $redirectTo = '/{client}/dashboard';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    public function addNewStaffFromMainPanel($client)
    {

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
        return view('staff.add_new_staff', compact(
            [
                'client',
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
                'sections'
            ]));
    }
    public function showLoginForm($client)
    {
        return view('Auth.login', compact('client'));
    }


    // Override the login method for custom logic
    public function login(Request $request)
    {
        // Validate the login request
      // Validation logic
    $this->validate($request, [
        'email' => 'required|string|email',
        'password' => 'required|string',
    ]);

        // Attempt to log the user in
        if ($this->attemptLogin($request))
        {

        $redirectTo = route('dashboard', ['client' => getCurrentClientName($request->path())]);
        // You can customize the redirect after registration
        return redirect($redirectTo);

        }


        // If the login attempt was unsuccessful, perform your custom logic here
        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    // Override the attemptLogin method to use Auth::attempt with custom logic
    protected function attemptLogin(Request $request)
    {
        // Your custom logic for attempting login
        $credentials = $request->only('email', 'password');
        return Auth::attempt($credentials, $request->filled('remember'));
    }


    protected function loggedOut(Request $request)
    {
        // Customize the logged out logic if needed
        return redirect(route('login', ['client' => $request->segment(1)]));
    }
    public function logout(Request $request)
    {
        Auth::guard()->logout();
        $request->session()->invalidate();
        $redirectTo = route('login', ['client' => getCurrentClientName($request->path())]);
        return redirect($redirectTo); // You can redirect to a different URL after logout
    }

    public function uploadNewStaffFromMainPanel(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'pic'                        => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'first_name'                 => 'required|string|max:255',
                'last_name'                  => 'required|string|max:255',
                'middle_name'                => 'nullable|string|max:255',
                'gender'                     => 'required|string|in:M,F,O',
                'category'                   => 'required|string|in:GEN,SC,ST,EWS,OTH',
                'dob'                        => 'required|date',
                'religion'                   => 'required|string|in:HINDU,MUSLIM,CHRISTIAN,SIKHS,BODH,JAIN,OTH',
                'blood_group'                => 'nullable|string|in:A,B,AB,O',
                'adhar_no'                   => 'required|string|max:255',
                'address'                    => 'required|string|max:255',
                'district'                   => 'required|string|max:255',
                'state'                      => 'required|string|max:255',
                'email'                      => 'required|email|max:255',
                'contact_no'                 => 'required|string|regex:/^[0-9]{10}$/',
                'high_school_year'           => 'nullable|string|max:255',
                'high_school_board'          => 'required|string|max:255',
                'high_school_per'            => 'required|string|max:255',
                'inter_year'                 => 'required|string|max:255',
                'inter_board'                => 'required|string|max:255',
                'inter_per'                  => 'required|string|max:255',
                'ug_year'                    => 'required|string|max:255',
                'ug_university'              => 'required|string|max:255',
                'ug_per'                     => 'required|string|max:255',
                'pg_year'                    => 'nullable|string|max:255',
                'pg_university'              => 'nullable|string|max:255',
                'pg_per'                     => 'nullable|string|max:255',
                'extra_qualification'        => 'nullable|string|max:255',
                'experience'                 => 'nullable|string|max:255',
                'bank_name'                  => 'required|string|max:255',
                'bank_branch_name'           => 'required|string|max:255',
                'bank_account_no'            => 'required|string|max:255',
                'bank_branch_ifsc_code'      => 'required|string|max:255',
                'nationality'                => 'required|string|max:255',

            ]);
            if ($validator->fails()) {
                //dd($validator->errors());
              return redirect()->back()->withErrors($validator)->withInput($request->all());
            }

            $data = $validator->validated();
            // $data = $request->all();

            $staffId = generateUniqueID('staff');

            $picName = null;
            if ($request->hasFile('pic')) {
                $pic = $request->file('pic');
                $picName =    generateAbbreviation(getCurrentClientName($request->path())).$staffId . '.' . $pic->getClientOriginalExtension();
                $path = $pic->move(public_path('staff'), $picName);
                // Save the logo path in the data array
                $data['pic'] = $picName;
            } else {
                $data['pic'] = null;
            }

            $data['staff_id'] = $staffId;
            $data['active_status'] = 'PENDING_FOR_PRINCIPAL';

            Staff::create($data);

            $redirectTo = route('add_new_staff', ['client' => getCurrentClientName($request->path())]);
            return redirect($redirectTo)->with('success', 'Student created successfully');
        } catch (\Exception $e) {
            // Handle any other exceptions
            //dd($e->getMessage());
            return redirect()->back()->with('error', 'Error creating student: ' . $e->getMessage())->withInput($request->all());
        }

    }


}
