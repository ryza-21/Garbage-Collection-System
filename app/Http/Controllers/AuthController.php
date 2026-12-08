<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Barangay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // Show registration form with active barangays
    public function showRegisterForm()
    {
        $barangays = Barangay::whereRaw(
            'LOWER(TRIM(status)) = ?',
            ['active']
        )
        ->orderBy('barangay_name')
        ->get();

        return view('auth.register', compact('barangays'));
    }

    // Register a new resident account
    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => [
                'required',
                'string',
                'max:100',
            ],

            'last_name' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'barangay_id' => [
                'required',
                'integer',
                Rule::exists('barangays', 'id')
                    ->where(function ($query) {
                        $query->whereRaw(
                            'LOWER(TRIM(status)) = ?',
                            ['active']
                        );
                    }),
            ],

            'registration_consent' => [
                'accepted',
            ],
        ]);

        $fullName = trim(
            $validated['first_name'] . ' ' . $validated['last_name']
        );

        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'name' => $fullName,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'barangay_id' => $validated['barangay_id'],
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('user.dashboard')
            ->with(
                'success',
                'Your resident account was created successfully.'
            );
    }

    // Show login form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($user->role === 'user') {
                return redirect()->route('user.dashboard');
            }

            Auth::logout();

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Your account role is not recognized.',
                ]);
        }

        return back()
            ->withErrors([
                'email' => 'Invalid email or password.',
            ])
            ->onlyInput('email');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
