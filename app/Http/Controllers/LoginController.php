<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    use \Illuminate\Foundation\Auth\AuthenticatesUsers;

    protected function sendFailedLoginResponse(Request $request)
    {
        // Redirect to register page with an error message
        return redirect('/register')->withErrors([
            'email' => 'No account found for this email. Please register first.',
        ]);
    }

    // After successful login, redirect to home
    protected $redirectTo = '/home';
}