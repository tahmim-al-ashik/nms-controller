<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'activated']);
    }

    /**
     * Show the form for editing the user's profile.
     */
    public function edit()
    {
        return view('edcpanel.profile.edit', ['user' => Auth::user()]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            'name'              => ['required', 'string', 'max:191'],
            'email'             => ['required', 'email', 'max:191', Rule::unique('users')->ignore($user->id)],
            'mobile_number'     => ['required', 'string', 'max:20'],
            'whatsapp_number'   => ['required', 'string', 'max:20'],
            'division'          => ['nullable', 'string', 'max:191'],
            'district'          => ['nullable', 'string', 'max:191'],
            'upazila'           => ['nullable', 'string', 'max:191'],
            'union'             => ['nullable', 'string', 'max:191'],
            'address_direction' => ['nullable', 'string', 'max:255'],
        ]);

        $user->fill($validatedData)->save();

        // Conditionally update password
        if ($request->filled('current_password')) {
            $request->validate([
                'current_password' => ['required', 'current_password'],
                'new_password'     => ['required', 'confirmed', Password::min(8)],
            ]);

            $user->update([
                'password' => Hash::make($request->new_password),
                'password_plain' => $request->new_password, // Update plain password if you are storing it
            ]);
        }

        return redirect()->route('edc.profile.show')->with('success', 'Profile updated successfully!');
    }
}
