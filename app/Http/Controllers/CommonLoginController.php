<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CommonLoginController extends Controller
{
    /**
     * Show login modal on home page.
     */
    public function login()
    {
        return redirect()
            ->route('home')
            ->with('open_login_modal', true);
    }

    /**
     * Authenticate user.
     *
     * All authenticated users are sent to the common /dashboard route.
     * The /dashboard route then loads the correct dashboard based on role.
     */
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        /*
        |--------------------------------------------------------------------------
        | INVESTOR APPROVAL
        |--------------------------------------------------------------------------
        */
        if (
            $user &&
            $user->role === 'investor' &&
            $user->verification_status !== 'approved'
        ) {
            throw ValidationException::withMessages([
                'email' => 'Your registration is still pending approval. Please wait for admin confirmation.',
            ])->errorBag('login');
        }

        /*
        |--------------------------------------------------------------------------
        | ACCOUNT STATUS
        |--------------------------------------------------------------------------
        */
        if ($user && $user->status !== 'active') {
            throw ValidationException::withMessages([
                'email' => 'Your account is inactive. Please contact support.',
            ])->errorBag('login');
        }

        /*
        |--------------------------------------------------------------------------
        | LOGIN
        |--------------------------------------------------------------------------
        */
        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials do not match our records.',
            ])->errorBag('login');
        }

        /*
        |--------------------------------------------------------------------------
        | REGENERATE SESSION
        |--------------------------------------------------------------------------
        */
        $request->session()->regenerate();

        /*
        |--------------------------------------------------------------------------
        | COMMON DASHBOARD
        |--------------------------------------------------------------------------
        |
        | Every role goes to /dashboard.
        | The dashboard route decides which dashboard to display.
        |
        */
        return redirect()->route('dashboard');
    }

    /**
     * Logout user.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('membership');
    }
}