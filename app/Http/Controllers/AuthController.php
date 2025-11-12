<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserMaster;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    
    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:user_masters', // match table
            'password' => 'required|min:6',
        ]);

        $user = UserMaster::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login');
    }


    
    public function showLogin()
    {
        return view('login');
    }

    
    

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!Auth::guard('web')->attempt($credentials)) {
            
            Log::error('Invalid login attempt', [
                'email' => $request->email,
                'ip' => $request->ip(),
                'timestamp' => now()
            ]);

            
            return back()->withErrors([
                'email' => 'Invalid credentials',
            ])->withInput();
        }

        $user = UserMaster::all();
        return view('create',compact('user'));
    }


    // Logout user
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
