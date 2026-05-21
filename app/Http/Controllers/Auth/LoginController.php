<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);
        
        // Demo users (in production, use proper database authentication)
        $demoUsers = [
            'admin' => 'Admin@123',
            'manager' => 'Manager@123',
            'hr' => 'HR@123456'
        ];
        
        $username = $request->username;
        $password = $request->password;
        
        if (isset($demoUsers[$username]) && $demoUsers[$username] === $password) {
            session(['logged_in' => true, 'username' => $username, 'user_type' => $username]);
            return redirect()->route('dashboard')->with('success', 'Logged in successfully!');
        }
        
        return back()->withInput()->withErrors(['username' => 'Invalid username or password.']);
    }
    
    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}