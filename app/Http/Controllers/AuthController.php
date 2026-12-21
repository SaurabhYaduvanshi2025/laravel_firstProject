<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PharIo\Manifest\AuthorCollection;

class AuthController extends AuthorCollection
{
    // 1. Login Form Dikhana (Agar pehle se login hai to seedha Dashboard)
    public function showLogin()
    {
        if (session()->has('user')) {
            return redirect('/dashboard');
        }
        return view('auth-login');
    }

    // 2. Login Process (Session Create + Automatic Redirect)
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Maan lo email match ho gaya (Real project mein yahan DB check hota hai)
        $request->session()->regenerate(); // Security: Nayi Session ID banata hai
        $request->session()->put('user', $request->input('email'));

        return redirect('/dashboard');
    }

    // 3. Protected Dashboard (Sirf active session wale ke liye)
    public function dashboard()
    {
        if (!session()->has('user')) {
            return redirect('/login')->with('error', 'Pehle login karein!');
        }
        return view('auth-dashboard');
    }

    // 4. Logout (Session Destroy + Cookie Invalidate)
    public function logout(Request $request)
    {
        $request->session()->invalidate();      // Server se session destroy
        $request->session()->regenerateToken(); // Purana CSRF token khatam

        return redirect('/login')->with('success', 'Logout ho gaya! Session destroy.');
    }
}
