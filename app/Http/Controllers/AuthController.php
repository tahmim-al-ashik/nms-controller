<?php
//AuthController
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            // If logged in, send to the correct landing based on activation
            return auth()->user()->is_active
                ? redirect()->route('edc.dashboard')
                : redirect()->route('edc.pending');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        // If your DB uses 'auth_id' instead of 'username', change the rule + attempt array.
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:191'],
            'password' => ['required', 'string', 'max:191'],
        ]);

        $remember = false; // set to true if you add a "remember me" checkbox later

        if (Auth::attempt([
            // Change to 'auth_id' => $credentials['username'] if you log in by auth_id
            'username' => $credentials['username'],
            'password' => $credentials['password'],
        ], $remember)) {

            // Prevent session fixation
            $request->session()->regenerate();

            // Inactive users go to the pending page with a friendly notice
          if (! auth()->user()->is_active) {
    $pendingUrl = app('router')->has('edc.pending')
        ? route('edc.pending')
        : url('/edcpanel/pending-activation');

    return redirect()->to($pendingUrl)
        ->with('status', 'Logged in successfully, but your account is not activated yet. Please contact the authority.');
}



            // Active users go to the dashboard
            return redirect()->route('edc.dashboard');
        }

        // Generic error prevents user enumeration
        throw ValidationException::withMessages([
            'username' => __('Invalid username or password.'),
        ])->redirectTo(route('login.form'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.form');
    }
}
