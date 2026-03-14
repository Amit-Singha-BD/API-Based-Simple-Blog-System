<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticationController extends Controller{
    public function loginView(){
        return view('Auth.login');
    }

    public function loginSubmit(Request $request){
        $validatedData = $request->validate([
            "email"    => "required|email",
            "password" => "required|min:8|max:20",
        ], [
            "email.required"    => "Email address is required.",
            "email.email"       => "Please enter a valid email address.",
            "password.required" => "Password is required.",
            "password.min"      => "Password must be at least 8 characters long.",
            "password.max"      => "Password cannot be longer than 20 characters.",
        ]);

        $credentials = [
            "email"    => $validatedData['email'],
            "password" => $validatedData['password'],
        ];

        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('success', 'You have successfully logged in. Welcome back!');
        }
        return back()->withInput()->with('error', 'Login failed. Please check your email and password and try again.');
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.view')->with('success', 'Logout successfully.');
    }
}
