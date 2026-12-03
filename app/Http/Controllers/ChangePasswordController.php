<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ChangePasswordController extends Controller
{
    /**
     * Show the change password form (shared by all portals).
     */
    public function edit()
    {
        return view('auth.change-password');
    }

    /**
     * Validate and update the logged-in user's password.
     */
    public function update(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'confirmed',
                'different:current_password',
                Password::min(8)->letters()->numbers(),
            ],
        ], [
            'current_password.current_password' => 'The current password you entered is incorrect.',
            'password.different'                => 'The new password must be different from your current password.',
            'password.confirmed'                => 'The new password and confirmation do not match.',
        ]);

        $request->user()->forceFill([
            'password' => Hash::make($request->password),
        ])->save();

        return back()->with('status', 'Your password has been updated successfully.');
    }
}