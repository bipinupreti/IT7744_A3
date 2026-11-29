<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            // Keep usernames unique and lowercase to match the login process.
            'username' => [
                'required',
                'string',
                'min:3',
                'max:32',
                'regex:/\A[a-z0-9_-]+\z/',
                'unique:users,username',
            ],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],

            // Ask users to type the password twice to catch typing errors.
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],

            // Store a password hash to protect the original password.
            'password' => Hash::make($validated['password']),
        ]);

        // Redirect so refreshing the page does not resubmit the registration.
        return redirect()->route('register')
            ->with('success', 'Your account was created successfully.');
    }
}