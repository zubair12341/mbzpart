<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone'      => ['nullable', 'string', 'max:30'],
            'password'   => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.unique'        => 'An account with this email already exists.',
            'password.confirmed'  => 'Passwords do not match.',
            'first_name.required' => 'First name is required.',
            'last_name.required'  => 'Last name is required.',
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'password'   => Hash::make($request->password),
            'is_active'  => true,
        ]);

        Auth::login($user);

        return redirect()->route('account.dashboard')
            ->with('success', 'Welcome, ' . $user->first_name . '! Your account has been created.');
    }
}
