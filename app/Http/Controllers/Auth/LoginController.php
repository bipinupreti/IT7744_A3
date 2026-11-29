<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:32'],
            'password' => ['required', 'string'],
        ]);

        // Usernames are stored in lowercase, so uppercase input works too.
        $credentials['username'] = strtolower($credentials['username']);

        if (! Auth::attempt($credentials)) {
            // Use one error message so the form does not reveal which usernames exist.
            return back()
                ->withErrors(['username' => 'The username or password is incorrect.'])
                ->onlyInput('username');
        }

        // Give the signed-in user a new session ID to prevent session fixation.
        $request->session()->regenerate();

        // Return to the page the user originally requested, or open the dashboard.
        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        // Clear the old session and issue a fresh CSRF token for the next form.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have been logged out.');
    }
}