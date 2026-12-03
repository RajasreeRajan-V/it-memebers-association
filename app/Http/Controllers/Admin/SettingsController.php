<?php

// app/Http/Controllers/Admin/SettingsController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    /**
     * Column names on the admins table.
     * Change these if your table uses different names.
     */
    protected string $usernameColumn = 'name';
    protected string $emailColumn    = 'email';

    public function index()
    {
        return view('admin.settings.index', [
            'admin'          => Auth::guard('admin')->user(),
            'usernameColumn' => $this->usernameColumn,
            'emailColumn'    => $this->emailColumn,
        ]);
    }

    public function updateUsername(Request $request)
    {
        $admin  = Auth::guard('admin')->user();
        $column = $this->usernameColumn;

        $request->validateWithBag('username', [
            'username' => [
                'required',
                'string',
                'min:3',
                'max:50',
                Rule::unique($admin->getTable(), $column)->ignore($admin->getKey()),
            ],
            'current_password' => ['required', 'current_password:admin'],
        ], [
            'current_password.current_password' => 'The password you entered is incorrect.',
        ]);

        $admin->forceFill([$column => $request->username])->save();

        return redirect()
            ->route('admin.settings.index')
            ->with('username_success', 'User name updated successfully.');
    }

    public function updateEmail(Request $request)
    {
        $admin  = Auth::guard('admin')->user();
        $column = $this->emailColumn;

        $request->validateWithBag('email', [
            'email' => [
                'required',
                'email:rfc',
                'max:255',
                Rule::unique($admin->getTable(), $column)->ignore($admin->getKey()),
            ],
            'current_password' => ['required', 'current_password:admin'],
        ], [
            'current_password.current_password' => 'The password you entered is incorrect.',
            'email.unique'                      => 'This email address is already in use.',
        ]);

        $admin->forceFill([$column => strtolower($request->email)])->save();

        return redirect()
            ->route('admin.settings.index')
            ->with('email_success', 'Email address updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password:admin'],
            'password'         => ['required', 'confirmed', 'different:current_password', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'Your current password is incorrect.',
            'password.different'                => 'The new password must be different from the current one.',
        ]);

        $admin->forceFill(['password' => Hash::make($request->password)])->save();

        // Keep this session alive and invalidate other devices
        Auth::guard('admin')->login($admin);
        $request->session()->regenerate();

        return redirect()
            ->route('admin.settings.index')
            ->with('password_success', 'Password changed successfully.');
    }
}