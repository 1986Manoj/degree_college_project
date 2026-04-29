<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
class RegisterController extends Controller
{

    protected $redirectTo = '/{client}/dashboard';
    protected $host_client = '';


    public function __construct()
    {
        $this->middleware('guest');
    }

    // Registration logic

    public function showRegistrationForm($client)
    {
        $this->host_client=$client;
        return view('auth.registration', compact('client'));
    }

    protected function register(Request $request)
    {

        $this->validate($request, [
            'name' => 'required|string',
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

     User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $path = $request->path();

        // Extract client identifier from the path
        $segments = explode('/', $path);
        $client = $this->getClientFromPathSegments($segments);
    $redirectTo = route('dashboard', ['client' => $client]);

    // You can customize the redirect after registration
    return redirect($redirectTo);
    }

    protected function registered(Request $request, $user)
    {
        // You can customize the redirect after registration
        return redirect('/dashboard');
    }

    private function getClientFromPathSegments($segments)
    {
        // Implement your logic to map path segments to client name
        // For example, you might extract the client name from the URL path
        // Here, the first segment of the path is considered as the client name
        return $segments[0] ?? null;
    }
}
