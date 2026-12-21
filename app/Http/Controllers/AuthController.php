<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'login_as' => 'required|in:admin,technician'
        ]);

        // 1. Technician Login Check
        if ($data['login_as'] === 'technician') {
            $tech = Technician::where('email', $data['email'])->first();
            
            if ($tech && $tech->password && Hash::check($data['password'], $tech->password)) {
                $request->session()->regenerate();
                $request->session()->put('technician_id', $tech->id);
                return redirect()->route('tech.tickets');
            }
            
            return back()->withErrors(['email' => 'Technician Email or Password is not correct.'])->onlyInput('email');
        }

        // 2. Admin Login Check
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email' => 'Admin Email or Password is not correct.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
       return redirect()->route('landing');
    }
}