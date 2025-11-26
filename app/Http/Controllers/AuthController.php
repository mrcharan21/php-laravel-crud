<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Signup Page
    public function signupPage() {
        return view('signup');
    }

    // Signup Logic
    public function signup(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        User::create([
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'age' => $request->age,
                'password' => Hash::make($request->password)
        ]);
        $request->session()->regenerate();

        return redirect('/login')->with('success', 'Account created successfully!');
    }

    // Login Page
    public function loginPage() {
        return view('login');
    }

    // Login Logic
    public function login(Request $request) {
        $request->validate([
                'email' => 'required|email',
                'password' => 'required|min:6',
        ]);

        if(Auth::attempt($request->only('email', 'password'))) {
            return redirect('/dashboard');
        }

        return back()->with('error', 'Invalid login details.');
    }

    // Logout
    public function logout() {
        Auth::logout();
        return redirect('/login');
    }
}

